<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends Staff_Controller {
    public function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
        $this->load->model('AdminModel');
        $this->load->model('SettingsModel');
        $this->load->model('OrderModel');
        $this->load->model('OperationsModel');
        $this->load->model('StaffModel');
        $this->load->library('upload');
    }
    /**
     * State-changing actions must be POST so they are covered by CSRF protection.
     */
    private function _requirePost($fallback) {
        if (strtoupper($this->input->method()) !== 'POST') {
            $this->session->set_flashdata('flashError', 'Invalid request.');
            redirect(base_url($fallback));
            exit;
        }
    }

    public function logout(){
       $this->session->sess_destroy();
       redirect(base_url('login'));
    }
    public function index()
    {
        $month = $this->input->get('month', TRUE) ?: date('Y-m');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }
        $data['selected_month']    = $month;
        $data['total_products']    = $this->db->where('status', 1)->count_all_results('products');
        $data['total_categories']  = $this->db->where('status', 1)->count_all_results('categories');
        $data['total_orders']      = $this->db->count_all_results('orders');
        $data['pending_orders']    = $this->db->where('status', 'pending')->count_all_results('orders');
        $data['total_enquiries']   = $this->db->where('is_deleted', 'N')->count_all_results('tbl_enquiries');
        $data['recent_orders']     = $this->db->order_by('id', 'DESC')->limit(5)->get('orders')->result();
        $data['recent_enquiries']  = $this->db->where('is_deleted', 'N')->order_by('id', 'DESC')->limit(5)->get('tbl_enquiries')->result();
        $data['ops_summary']       = $this->OperationsModel->getMonthlySummary($month, $this->currentUserId, $this->currentRoleId);
        $data['staff_performance'] = $this->OperationsModel->getStaffPerformance($month);
        $this->load->view('home/dashboard', $data);
    }
	public function enquiry()
	{
		$this->load->view('home/enquiry');
	}
    public function editProduct($product_id)
    {

        $data['category'] = $this->AdminModel->getCategory();

        // MAIN PRODUCT
        $data['product_details'] = $this->AdminModel->getProductDetails($product_id);

        // GALLERY IMAGES
        $data['gallery'] = $this->AdminModel->getProductGallery($product_id);

        // TIER PRICING
        $data['tiers'] = $this->AdminModel->getTierPricing($product_id);

        if (empty($data['product_details'])) {
            $this->session->set_flashdata('status', false);
            $this->session->set_flashdata('message', '❌ Product not found.');
            redirect('Admin/addProject');
            return;
        }

        $this->load->view('home/edit_product', $data);
    }
    public function deleteImageAjax()
{
    $type  = $this->input->post('type');
    $id    = $this->input->post('id');
    $image = $this->input->post('image');

    $this->load->model('AdminModel');

    $product = $this->AdminModel->getProductDetails($id);

    if (!$product) {
        echo json_encode(['status'=>false,'message'=>'Product not found']);
        return;
    }

    // ================= MAIN IMAGE =================
    if ($type == 'main') {

        $file = FCPATH.'uploads/products/'.basename((string)$product['main_image']);
        if (!empty($product['main_image']) && is_file($file)) {
            unlink($file);
        }

        $this->db->where('id',$id)
                 ->update('products',['main_image'=>'']);

        echo json_encode(['status'=>true]);
        return;
    }

    // ================= OG IMAGE =================
    if ($type == 'og') {

        $file = FCPATH.'uploads/products_og/'.basename((string)$product['og_image']);
        if (!empty($product['og_image']) && is_file($file)) {
            unlink($file);
        }

        $this->db->where('id',$id)
                 ->update('products',['og_image'=>'']);

        echo json_encode(['status'=>true]);
        return;
    }

    // ================= GALLERY IMAGE =================
    // Gallery images are removed through deleteGalleryImageAjax, which looks the
    // file name up in the database instead of trusting a name sent by the browser.
    if ($type == 'gallery') {
        echo json_encode(['status'=>false,'message'=>'Use the gallery Remove button.']);
        return;
    }

    echo json_encode(['status'=>false,'message'=>'Invalid type']);
}
	public function addProject()
	{
	    $data['category']=$this->AdminModel->getCategory();  
		$this->load->view('home/add_project',$data);
	}
	public function tbl_banner()
	{
	    $data['banner_images']     = $this->db->get("tbl_banner_images")->result();
	   // print_r($data);die;
		$this->load->view('home/banner',$data);
	}
	public function category()
	{
		$this->load->view('home/category_list');
	}
	public function list_blog()
	{
		$this->load->view('home/list_blog');
	}
	public function banner_list()
	{
		$this->load->view('home/banner_list');
	}
public function addBanner(){

	$data=$_FILES;
            $data=$this->AdminModel->addBanner($data); 
            if($data){
			$this->session->set_flashdata('flashSuccess',' Images  Added!');
			 ps_safe_redirect_back('Admin');
		}else{
			$this->session->set_flashdata('flashError','Something went wrong!');
            ps_safe_redirect_back('Admin');
		}
    }
public function deleteBanner($id){
		$this->_requirePost('Admin/tbl_banner');
		$result = $this->AdminModel->deleteBanner($id);
		if($result){
			$this->session->set_flashdata('flashSuccess','Banner Image Deleted');
			ps_safe_redirect_back('Admin');
		}else{
			$this->session->set_flashdata('flashError','permission denied!');
			ps_safe_redirect_back('Admin');
		}

	}
	public function viewProducts()
	{
	    $data['category']=$this->AdminModel->getCategory();   
		$this->load->view('home/product_list',$data);
	}
public function addProduct()
{
    $this->load->model('AdminModel');
    $this->load->library('form_validation');

    /* ================= FORM VALIDATION ================= */
    $this->form_validation->set_rules('product_name', 'Product Name', 'required|trim');
    $this->form_validation->set_rules('price', 'Price', 'required|numeric');
    $this->form_validation->set_rules('seo_slug', 'Slug', 'required|trim');

    if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('status', false);
        $this->session->set_flashdata('message', '❌ Validation Failed: ' . validation_errors());
        redirect('Admin/addProject');
        return;
    }

    /* ================= START TRANSACTION ================= */
    $this->db->trans_begin();

    /* ================= IMAGE UPLOAD ================= */
    $main_image = $this->_uploadImage('main_image', './uploads/products/');
    $og_image   = $this->_uploadImage('og_image', './uploads/products_og/');

    /* ================= PRODUCT DATA ================= */
    $data = [
        'category_id'          => $this->input->post('category_id', TRUE),
        'product_name'         => $this->input->post('product_name', TRUE),
        'product_type'         => $this->input->post('product_type', TRUE),
        'slug'                 => $this->input->post('seo_slug', TRUE),
        'pricing_type'         => $this->input->post('pricing_type', TRUE),
        'pricing_unit'         => ($this->input->post('pricing_unit', TRUE) === 'sqm') ? 'sqm' : 'piece',
        'price'                => $this->input->post('price', TRUE),
        'discount_price'       => $this->input->post('discount_price', TRUE),
        'base_cost'            => (float)$this->input->post('base_cost'),
        'moq'                  => $this->input->post('moq', TRUE),
        'turnaround_time'      => $this->input->post('turnaround_time', TRUE),
        'main_image'           => $main_image,
        'requires_file_upload' => $this->input->post('requires_file_upload', TRUE),
        'paper_type'           => $this->input->post('paper_type', TRUE),
        'size'                 => $this->input->post('size', TRUE),
        'color'                => $this->input->post('color', TRUE),
        'material'             => $this->input->post('material', TRUE),
        'short_description'    => $this->input->post('short_description', TRUE),
        'description'          => $this->input->post('description', TRUE),

        /* SEO */
        'seo_focus_keyword'    => $this->input->post('seo_focus_keyword', TRUE),
        'seo_title'            => $this->input->post('seo_title', TRUE),
        'seo_slug'             => $this->input->post('seo_slug', TRUE),
        'seo_description'      => $this->input->post('seo_description', TRUE),
        'seo_keywords'         => $this->input->post('seo_keywords', TRUE),
        'meta_robots'          => $this->input->post('meta_robots', TRUE),
        'canonical_url'        => $this->input->post('canonical_url', TRUE),
        'schema_markup'        => $this->input->post('schema_markup', TRUE),

        /* OG */
        'og_title'             => $this->input->post('og_title', TRUE),
        'og_description'       => $this->input->post('og_description', TRUE),
        'og_image'             => $og_image,
        'status'               => $this->input->post('status', TRUE)
    ];

    /* ================= INSERT PRODUCT ================= */
    $product_id = $this->AdminModel->insertProduct($data);

    if (!$product_id) {
        $this->db->trans_rollback();
        $this->session->set_flashdata('status', false);
        $this->session->set_flashdata('message', '❌ Failed to insert product baseline core data.');
        redirect('Admin/addProject');
        return;
    }

    /* ================= GALLERY IMAGES ================= */
    if (!empty($_FILES['gallery']['name'][0])) {
        $files = $_FILES['gallery'];
        $gallery_data = [];

        for ($i = 0; $i < count($files['name']); $i++) {
            $_FILES['file']['name']     = $files['name'][$i];
            $_FILES['file']['type']     = $files['type'][$i];
            $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
            $_FILES['file']['error']    = $files['error'][$i];
            $_FILES['file']['size']     = $files['size'][$i];

            $image = $this->_uploadImage('file', './uploads/products/');
            if ($image) {
                $gallery_data[] = [
                    'product_id' => $product_id,
                    'image'      => $image
                ];
            }
        }

        if (!empty($gallery_data)) {
            if (!$this->AdminModel->insertGallery($gallery_data)) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('status', false);
                $this->session->set_flashdata('message', '❌ Gallery upload failed to bind to database record.');
                redirect('Admin/addProject');
                return;
            }
        }
    }

    /* ================= TIER PRICING ================= */
    $tier_min   = $this->input->post('tier_min', TRUE);
    $tier_max   = $this->input->post('tier_max', TRUE);
    $tier_price = $this->input->post('tier_price', TRUE);

    if (!empty($tier_price) && is_array($tier_price)) {
        $tier_data = [];
        for ($i = 0; $i < count($tier_price); $i++) {
            if (!empty($tier_price[$i])) {
                $tier_data[] = [
                    'product_id' => $product_id,
                    'min_qty'    => $tier_min[$i] ?? 0,
                    'max_qty'    => $tier_max[$i] ?? 0,
                    'price'      => $tier_price[$i]
                ];
            }
        }

        if (!empty($tier_data)) {
            if (!$this->AdminModel->insertTierPricing($tier_data)) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('status', false);
                $this->session->set_flashdata('message', '❌ Tier pricing data tracking assignment failed.');
                redirect('Admin/addProject');
                return;
            }
        }
    }

    /* ================= FINAL TRANSACTION CHECK ================= */
    if ($this->db->trans_status() === FALSE) {
        $this->db->trans_rollback();
        $this->session->set_flashdata('status', false);
        $this->session->set_flashdata('message', '❌ Product NOT saved. Database engine execution error.');
    } else {
        $this->db->trans_commit();
        $this->session->set_flashdata('status', true);
        $this->session->set_flashdata('message', '✅ Product saved successfully!');
    }

    redirect('Admin/addProject');
}

private function _uploadImage($field_name, $upload_path)
{
    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, TRUE);
    }

    if (empty($_FILES[$field_name]['name'])) {
        return '';
    }

    $config['upload_path']   = $upload_path;
    $config['allowed_types'] = 'jpg|jpeg|png|webp';
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload');
    $this->upload->initialize($config);

    if ($this->upload->do_upload($field_name)) {
        $data = $this->upload->data();
        return $data['file_name'];
    }

    return '';
}
public function allProducts()
{
    $data = array();

    $records = $this->AdminModel->allProducts($_POST);

    $i = $_POST['start'];

    foreach ($records as $row)
    {
        $i++;

        $image = !empty($row->main_image) && file_exists(FCPATH.'uploads/products/'.$row->main_image)
            ? base_url('uploads/products/'.$row->main_image)
            : base_url('assets/admin/images/no-image.png');

        $status = ($row->status == 1)
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-danger">Inactive</span>';

        $price = ($row->pricing_type == 'fixed')
            ? 'QAR '.number_format($row->price,2)
            : '<span class="badge bg-info">Tier Pricing</span>';

        $buttons = '
            <a href="'.base_url('Admin/editProduct/'.$row->id).'" class="link-primary me-2">
                <i class="ri-pencil-fill fs-18"></i>
            </a>

          <a href="javascript:void(0);" onclick="delete_product('.(int)$row->id.')" class="link-danger" data-bs-toggle="modal" 
           data-bs-target="#deleteProduct"> <i class="ri-delete-bin-5-fill fs-18"></i> </a>
        ';

        $data[] = array(
            $i,

            '<div class="d-flex align-items-center">
                <div class="flex-shrink-0 me-2">
                    <img src="'.$image.'" class="avatar-sm rounded" alt="">
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-0">'.html_escape($row->product_name).'</h6>
                    <small class="text-muted">'.html_escape($row->product_type).'</small>
                </div>
            </div>',

            html_escape($row->category_name),

            html_escape($row->slug),

            $price,

            html_escape($row->moq),

            html_escape($row->turnaround_time),

            $status,

            $buttons
        );
    }

    $output = array(
        "draw"            => intval($_POST['draw']),
        "recordsTotal"    => $this->AdminModel->allProducts($_POST, "filter"),
        "recordsFiltered" => $this->AdminModel->allProducts($_POST, "filter"),
        "data"            => $data
    );

    echo json_encode($output);
}


	public function addCategory()
    {
        // ---- Basic validation ----
        $this->form_validation->set_rules('category_name', 'Category Name', 'required|trim');
 
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('Admin/category'); // adjust to your category listing route
            return;
        }
 
        // ---- Build slug (fallback if JS didn't fill it / was left blank) ----
        $category_name = $this->input->post('category_name', TRUE);
        $seo_slug      = $this->input->post('seo_slug', TRUE);
 
        if (empty($seo_slug)) {
            $seo_slug = url_title($category_name, 'dash', TRUE); // CI helper, needs url helper loaded
        } else {
            $seo_slug = url_title($seo_slug, 'dash', TRUE);
        }
 
        // Ensure slug is unique
        $seo_slug = $this->AdminModel->get_unique_slug($seo_slug);
 
        // ---- Handle colored image upload (required) ----
        $colored_image = $this->upload_category_image('category_image_colored', TRUE);
        if ($colored_image === FALSE) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('Admin/category');
            return;
        }
 
        // ---- Handle transparent PNG upload (optional) ----
        $backgroundless_image = '';
        if (!empty($_FILES['category_image_backgroundless']['name'])) {
            $backgroundless_image = $this->upload_category_image('category_image_backgroundless', FALSE);
            if ($backgroundless_image === FALSE) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('Admin/category');
                return;
            }
        }
 
        // ---- Collect all fields into one array for the model ----
        $data = array(
            'category_name'                => $category_name,
            'parent_id'                    => (int) $this->input->post('parent_id'),
            'status'                       => (int) $this->input->post('status'),
            'sort_order'                   => (int) $this->input->post('sort_order'),
 
            'seo_slug'                     => $seo_slug,
            'seo_title'                    => $this->input->post('seo_title', TRUE),
            'seo_description'              => $this->input->post('seo_description', TRUE),
            'seo_keywords'                 => $this->input->post('seo_keywords', TRUE),
            'meta_robots'                  => $this->input->post('meta_robots', TRUE),
 
            'short_description'            => $this->input->post('short_description', TRUE),
            'tags'                         => $this->input->post('tags', TRUE),
 
            'og_title'                     => $this->input->post('og_title', TRUE),
            'og_description'               => $this->input->post('og_description', TRUE),
 
            'category_image_colored'       => $colored_image,
            'category_image_backgroundless'=> $backgroundless_image,
            'image_alt_text'                => $this->input->post('image_alt_text', TRUE),
 
            'created_at'                   => date('Y-m-d H:i:s'),
        );
 
        // ---- Fallbacks: OG fields default to SEO fields if left blank ----
        if (empty($data['og_title'])) {
            $data['og_title'] = $data['seo_title'];
        }
        if (empty($data['og_description'])) {
            $data['og_description'] = $data['seo_description'];
        }
 
        $inserted = $this->AdminModel->add_category($data);
 
        if ($inserted) {
            $this->session->set_flashdata('success', 'Category added successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to add category. Please try again.');
        }
 
        redirect('Admin/category'); // adjust to your actual listing route
    }
 
    /**
     * Shared upload handler for both category image fields
     *
     * @param string $field_name  the <input name="..."> to read
     * @param bool   $required    whether this field must produce a file
     * @return string|false       filename on success, false on failure
     */
    private function upload_category_image($field_name, $required = TRUE)
    {
        $upload_path = './uploads/categories/';
 
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, TRUE);
        }
 
        // Extension is added by the upload library after it validates the file type
        $new_name = 'cat_' . time() . '_' . bin2hex(random_bytes(6));
 
        $config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 2048, // KB
            'file_name'     => $new_name,
        );
 
        $this->upload->initialize($config);
 
        if (!$this->upload->do_upload($field_name)) {
            // If field was optional and simply empty, treat as non-error
            if (!$required && empty($_FILES[$field_name]['name'])) {
                return '';
            }
            return false;
        }
 
        $uploaded = $this->upload->data();
        return $uploaded['file_name'];
    }
public function categoryDetails()
{
    $data = array();

    $records = $this->AdminModel->categoryDetails($_POST);
    $i = $_POST['start'];

    foreach ($records as $row)
    {
        $i++;

        $row_data = array(); // FIX: initialize properly

        $row_data[] = $i;
        $row_data[] = html_escape($row->category_name);

        // Convert status (1/0) to readable text
        $row_data[] = ($row->status == 1) ? 'Active' : 'Inactive';

        $btn = "";

        $btn .= '<a data-bs-target="#editCategory" data-bs-toggle="modal"
                    style="cursor:pointer;"
                    class="link-primary"
                    onClick="edit_category(' . $row->id . ')">
                    <i class="las la-user-edit" style="font-size:27px"></i>
                </a>';

        $btn .= '<a data-bs-target="#deleteCategory" data-bs-toggle="modal"
                    style="cursor:pointer;"
                    class="link-danger"
                    onClick="delete_category(' . $row->id . ')">
                    <i class="las la-trash-alt" style="font-size:27px"></i>
                </a>';

        $row_data[] = $btn;

        $data[] = $row_data;
    }

    // FIX: call model only once for filter
    $recordsTotal = $this->AdminModel->categoryDetails($_POST, "filter");

    $output = array(
        "draw" => $_POST['draw'],
        "recordsTotal" => $recordsTotal,
        "recordsFiltered" => $recordsTotal,
        "data" => $data,
    );

    echo json_encode($output);
}
	public function categoryDetailsById(){
		$category = $this->input->post('category_id');
		$details= $this->AdminModel->getCategoryDetails($category);
		echo json_encode($details);
	}

public function editCategory()
{
    $id = $this->input->post('category_id');

    // Get existing data
    $currentCategory = $this->AdminModel->getCategoryDetails($id);

    $data = array(
        'category_name'     => $this->input->post('category_name'),
        'parent_id'         => $this->input->post('parent_id'),
        'status'            => $this->input->post('status'),
        'sort_order'        => $this->input->post('sort_order'),

        // SEO
        'seo_slug'          => $this->input->post('seo_slug'),
        'seo_title'         => $this->input->post('seo_title'),
        'seo_description'   => $this->input->post('seo_description'),
        'seo_keywords'      => $this->input->post('seo_keywords'),
        'meta_robots'       => $this->input->post('meta_robots'),

        // CONTENT
        'short_description' => $this->input->post('short_description'),
        'tags'              => $this->input->post('tags'),

        // OG
        'og_title'          => $this->input->post('og_title'),
        'og_description'    => $this->input->post('og_description'),

        // ALT TEXT
        'image_alt_text'    => $this->input->post('image_alt_text'),

        'updated_at'        => date('Y-m-d H:i:s')
    );

    $uploadPath = "uploads/categories/";

    // =========================
    // IMAGE: COLORED
    // =========================
    if (!empty($_FILES['category_image_colored']['name'])) {
        $colored_image = $this->upload_category_image('category_image_colored', TRUE);
        if ($colored_image === false) {
            $this->session->set_flashdata('flashError', 'Colored image must be a JPG, PNG or WEBP under 2 MB.');
            ps_safe_redirect_back('Admin/category');
        }
        if (!empty($currentCategory->category_image_colored)) {
            $old = $uploadPath . basename($currentCategory->category_image_colored);
            if (is_file($old)) {
                @unlink($old);
            }
        }
        $data['category_image_colored'] = $colored_image;
    }

    // =========================
    // IMAGE: BACKGROUNDLESS
    // =========================
    if (!empty($_FILES['category_image_backgroundless']['name'])) {
        $bg_image = $this->upload_category_image('category_image_backgroundless', TRUE);
        if ($bg_image === false) {
            $this->session->set_flashdata('flashError', 'Transparent image must be a JPG, PNG or WEBP under 2 MB.');
            ps_safe_redirect_back('Admin/category');
        }
        if (!empty($currentCategory->category_image_backgroundless)) {
            $old = $uploadPath . basename($currentCategory->category_image_backgroundless);
            if (is_file($old)) {
                @unlink($old);
            }
        }
        $data['category_image_backgroundless'] = $bg_image;
    }

    // =========================
    // UPDATE DATABASE
    // =========================
    $result = $this->AdminModel->editCategory($id, $data);

    if ($result) {
        $this->session->set_flashdata('flashSuccess', 'Category Updated Successfully!');
    } else {
        $this->session->set_flashdata('flashError', 'Update Failed!');
    }

    ps_safe_redirect_back('Admin');
}
	
	public function deleteCategory(){
	    $id = $this->input->post('delete_work');
		$data = array('status'=>'Deactive',
					  );
		$result = $this->AdminModel->editCategory($id,$data);
		if($result==true){
			$this->session->set_flashdata('flashSuccess','Category Deleted!');
			ps_safe_redirect_back('Admin');
		}else{
			 $this->session->set_flashdata('flashError','Failed!');
            ps_safe_redirect_back('Admin');
		}

	}
	public function deleteEnquiry(){
	    $id = $this->input->post('delete_work');
		$data = array('is_deleted'=>'Y',
					  );
		$result = $this->AdminModel->deleteEnquiry($id,$data);
		if($result==true){
			$this->session->set_flashdata('flashSuccess','Enquiry Deleted!');
			ps_safe_redirect_back('Admin');
		}else{
			 $this->session->set_flashdata('flashError','Failed!');
            ps_safe_redirect_back('Admin');
		}

	}
 public function addBlog(){
            //   print_r($_POST);die; 
        $file_name = strtotime(date('Y-m-d H:i:s'));
        $config['upload_path']   = "assets/uploads/blog_image"; 
		$config['file_name']     = 'blog_image_'.$file_name; 
		$config['allowed_types'] = 'jpg|png|jpeg';
    // 	$config['max_size'] = 1024;
        $config['max_width'] = 1920;
        $config['max_height'] = 800;
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if (!$this->upload->do_upload('image')) {
             $this->session->set_flashdata('flashError',$this->upload->display_errors() );
             ps_safe_redirect_back('Admin');
        } else {
        $uploadedImage = $this->upload->data();
			$data = array(  
				 'image'             =>  $uploadedImage['file_name'],
                'heading'            => $this->input->post('heading'),
                'shot_description'   => $this->input->post('shot_description'),
                'status'             =>'Active',
                'is_deleted'         =>'N',
				'created_at'         => date('Y-m-d H:i:s'),
			);  
			 $response = $this->AdminModel->addBlog($data);
			if($response){

			$this->session->set_flashdata('flashSuccess', 'Blog Added successfully');
			 ps_safe_redirect_back('Admin');
			}
        }
     }
    public function getBlogList(){
        $data =$row = array() ;
        $user = $this->AdminModel->getBlogList($_POST);
        $i = $_POST['start'];
        foreach($user as $row){
		$i++;
		$row_data[]   =   $i;
		$row_data[]   =   "<img class='vendor-thumb' src='" . base_url() . "assets/uploads/blog_image/".$row->image."' style='height:200px;width:200px'>";
		$row_data[]   =   html_escape(substr(strip_tags($row->heading), 0, 54));
		
	    $row_data[]   =  html_escape(substr(strip_tags($row->shot_description), 0, 60));
		$btn		  =	  "";
		$btn		 .=	  "<a data-bs-toggle='modal' data-bs-target='#editBanner' onclick='getBanner_list(".$row->id.")'  class='edit-item-btn'><i class='las la-user-edit' style='font-size: 24px;color:##88aaf3;';></i></a>&nbsp";
		$btn		 .=	  "<a data-bs-target='#deletebanner' data-bs-toggle='modal' onclick='delete_banner(".$row->id.")' class='='btn btn-soft-danger'><i class=' las la-trash-alt' style='font-size: 20px;color:#f06548'></i></a>";
		
		$row_data[]   =$btn;
		$data[]       =   $row_data;   
		$row_data     =   array();
        }
        $output = array(
        "draw" => $_POST['draw'],
        "recordsTotal" => $this->AdminModel->getBlogList($_POST,"filter"),
        "recordsFiltered" => $this->AdminModel->getBlogList($_POST,"filter"),
        "data" => $data,
        );
        echo json_encode($output);   
        }
            public function get_Blog(){
          
        $id = $this->input->post('id');
		$this->db->where('id',$id);
		$result = $this->db->get('tbl_blog')->row();
		echo json_encode($result);
      }
      	public function editBlog()
        {
        $id = $this->input->post('id');
        $data = array(
            'heading'          =>      $this->input->post('heading'),
            'shot_description' =>      $this->input->post('shot_description'),
            'status'           =>     'Active',
            'is_deleted'       =>      'N',
            'modified_at'      =>      date('Y-m-d H:i:s'),
        );
            $this->load->library('upload');
            $file_name = strtotime(date('Y-m-d H:i:s'));
            $config['upload_path'] = FCPATH . 'assets/uploads/blog_image';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name']     = 'blog_image'.$file_name;
            $config['max_size'] = 1024;
            $config['max_width'] = 1920;
            $config['max_height'] = 800;
           
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('image')) {
                $uploadedImage = $this->upload->data();
                $data['image'] = $uploadedImage['file_name'];
                 $this->session->set_flashdata('flashSuccess', 'Blog Updated!');
            } else {
                $error = $this->upload->display_errors();
                // echo "File upload failed: " . $error;
                $this->session->set_flashdata('flashError', 'File upload failed!',$error);
            }
            
        
        $result = $this->AdminModel->editBlog($id, $data);
        if ($result == true) {
            $this->session->set_flashdata('flashSuccess', 'Blog Updated!');
              ps_safe_redirect_back('Admin');
        } else {
            $this->session->set_flashdata('flashError', 'Blog Update Failed!');
              ps_safe_redirect_back('Admin');
        }
      }
  	    public function deleteBlog(){
        $id = $this->input->post('id');
        $data = array(
            'status'=>'Deactive',
            'is_deleted'=>'Y',
        );
	    $status = $this->AdminModel->deleteBlog($id,$data);
		if($status>0){
	    $this->session->set_flashdata('flashSuccess', 'Deleted successfully');
		}else{
	    $this->session->set_flashdata('flashError', 'Something Went Wrong');
		}
	     ps_safe_redirect_back('Admin');
        }
     public function addBannerList(){
            //   print_r($_POST);die; 
        $file_name = strtotime(date('Y-m-d H:i:s'));
        $config['upload_path']   = "assets/uploads/banner_image"; 
		$config['file_name']     = 'banner_image_'.$file_name; 
		$config['allowed_types'] = 'jpg|png|jpeg';
    // 	$config['max_size'] = 1024;
        $config['max_width'] = 1920;
        $config['max_height'] = 800;
        $this->load->library('upload', $config);
        $this->upload->initialize($config);
        if (!$this->upload->do_upload('image')) {
             $this->session->set_flashdata('flashError',$this->upload->display_errors() );
             ps_safe_redirect_back('Admin');
        } else {
        $uploadedImage = $this->upload->data();
			$data = array(  
				 'image'             =>  $uploadedImage['file_name'],
                'heading'            => $this->input->post('heading'),
                'shot_description'   => $this->input->post('shot_description'),
                'status'             =>'Active',
                'is_deleted'         =>'N',
				'created_at'         => date('Y-m-d H:i:s'),
			);  
			 $response = $this->AdminModel->addBannerList($data);
			if($response){

			$this->session->set_flashdata('flashSuccess', 'Blog Added successfully');
			 ps_safe_redirect_back('Admin');
			}
        }
     }
 public function getBannerList(){
        $data =$row = array() ;
        $user = $this->AdminModel->getBannerList($_POST);
        $i = $_POST['start'];
        foreach($user as $row){
		$i++;
		$row_data[]   =   $i;
		$row_data[]   =   "<img class='vendor-thumb' src='" . base_url() . "assets/uploads/banner_image/".$row->image."' style='height:200px;width:200px'>";
		$row_data[]   =   html_escape(substr(strip_tags($row->heading), 0, 54));
		
	    $row_data[]   =  html_escape(substr(strip_tags($row->shot_description), 0, 60));
		$btn		  =	  "";
		$btn		 .=	  "<a data-bs-toggle='modal' data-bs-target='#editBanner' onclick='getBanner_list(".$row->id.")'  class='edit-item-btn'><i class='las la-user-edit' style='font-size: 24px;color:##88aaf3;';></i></a>&nbsp";
		$btn		 .=	  "<a data-bs-target='#deletebanner' data-bs-toggle='modal' onclick='delete_banner(".$row->id.")' class='='btn btn-soft-danger'><i class=' las la-trash-alt' style='font-size: 20px;color:#f06548'></i></a>";
		
		$row_data[]   =$btn;
		$data[]       =   $row_data;   
		$row_data     =   array();
        }
        $output = array(
        "draw" => $_POST['draw'],
        "recordsTotal" => $this->AdminModel->getBannerList($_POST,"filter"),
        "recordsFiltered" => $this->AdminModel->getBannerList($_POST,"filter"),
        "data" => $data,
        );
        echo json_encode($output);   
        }
            public function get_Banner(){
          
        $id = $this->input->post('id');
		$this->db->where('id',$id);
		$result = $this->db->get('tbl_banner')->row();
		echo json_encode($result);
      }
      	public function editBanner()
        {
        $id = $this->input->post('id');
        $data = array(
            'heading'          =>      $this->input->post('heading'),
            'shot_description' =>      $this->input->post('shot_description'),
            'status'           =>     'Active',
            'is_deleted'       =>      'N',
            'modified_at'      =>      date('Y-m-d H:i:s'),
        );
            $this->load->library('upload');
            $file_name = strtotime(date('Y-m-d H:i:s'));
            $config['upload_path'] = FCPATH . 'assets/uploads/banner_image';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name']     = 'banner_image'.$file_name;
            $config['max_size'] = 1024;
            $config['max_width'] = 1920;
            $config['max_height'] = 800;
           
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('image')) {
                $uploadedImage = $this->upload->data();
                $data['image'] = $uploadedImage['file_name'];
                 $this->session->set_flashdata('flashSuccess', 'Banner Updated!');
            } else {
                $error = $this->upload->display_errors();
                // echo "File upload failed: " . $error;
                $this->session->set_flashdata('flashError', 'File upload failed!',$error);
            }
            
        
        $result = $this->AdminModel->editBanner($id, $data);
        if ($result == true) {
            $this->session->set_flashdata('flashSuccess', 'Banner Updated!');
              ps_safe_redirect_back('Admin');
        } else {
            $this->session->set_flashdata('flashError', 'Banner Update Failed!');
              ps_safe_redirect_back('Admin');
        }
      }
  	    public function deleteBannerList(){
        $id = $this->input->post('id');
        $data = array(
            'status'=>'Deactive',
            'is_deleted'=>'Y',
        );
	    $status = $this->AdminModel->deleteBannerList($id,$data);
		if($status>0){
	    $this->session->set_flashdata('flashSuccess', 'Deleted successfully');
		}else{
	    $this->session->set_flashdata('flashError', 'Something Went Wrong');
		}
	     ps_safe_redirect_back('Admin');
        }   
 public function updateProduct($id)
{
    $this->load->model('AdminModel');

    $this->db->trans_begin();

    $product = $this->AdminModel->getProductDetails($id);

    if (!$product) {
        $this->session->set_flashdata('message','Product not found');
        redirect('Admin/viewProducts');
        return;
    }

    // ================= IMAGE UPLOAD =================
    $main_image = $this->_uploadImage('main_image','./uploads/products/');
    $og_image   = $this->_uploadImage('og_image','./uploads/products_og/');

    // ================= MAIN DATA =================
    $data = [
        'product_name'      => $this->input->post('product_name', TRUE),
        'category_id'       => $this->input->post('category_id', TRUE),
        'product_type'     => $this->input->post('product_type', TRUE),
        'status'           => $this->input->post('status', TRUE),

        'pricing_type'     => $this->input->post('pricing_type', TRUE),
        'pricing_unit'     => ($this->input->post('pricing_unit', TRUE) === 'sqm') ? 'sqm' : 'piece',
        'moq'              => $this->input->post('moq', TRUE),
        'turnaround_time'  => $this->input->post('turnaround_time', TRUE),

        'price'            => $this->input->post('price', TRUE),
        'discount_price'   => $this->input->post('discount_price', TRUE),
        'base_cost'        => (float)$this->input->post('base_cost'),

        'short_description'=> $this->input->post('short_description', TRUE),
        'description'      => $this->input->post('description', TRUE),

        // SEO
        'seo_focus_keyword'=> $this->input->post('seo_focus_keyword', TRUE),
        'seo_slug'         => $this->input->post('seo_slug', TRUE),
        'seo_title'        => $this->input->post('seo_title', TRUE),
        'seo_description'  => $this->input->post('seo_description', TRUE),
        'seo_keywords'     => $this->input->post('seo_keywords', TRUE),
        'meta_robots'      => $this->input->post('meta_robots', TRUE),
        'canonical_url'    => $this->input->post('canonical_url', TRUE),
        'schema_markup'    => $this->input->post('schema_markup', TRUE),

        'og_title'         => $this->input->post('og_title', TRUE),
        'og_description'   => $this->input->post('og_description', TRUE),
    ];

    // ================= IMAGE REPLACEMENT + CLEAN OLD FILE =================

    if (!empty($main_image)) {

        if (!empty($product['main_image']) && file_exists('./uploads/products/'.$product['main_image'])) {
            unlink('./uploads/products/'.$product['main_image']);
        }

        $data['main_image'] = $main_image;
    }

    if (!empty($og_image)) {

        if (!empty($product['og_image']) && file_exists('./uploads/products_og/'.$product['og_image'])) {
            unlink('./uploads/products_og/'.$product['og_image']);
        }

        $data['og_image'] = $og_image;
    }

    $this->db->where('id',$id)->update('products',$data);
        // ================= GALLERY UPLOAD =================
    if (!empty($_FILES['gallery']['name'][0])) {

        $files = $_FILES['gallery'];
        $gallery_data = [];

        for ($i = 0; $i < count($files['name']); $i++) {

            $_FILES['file']['name']     = $files['name'][$i];
            $_FILES['file']['type']     = $files['type'][$i];
            $_FILES['file']['tmp_name'] = $files['tmp_name'][$i];
            $_FILES['file']['error']    = $files['error'][$i];
            $_FILES['file']['size']     = $files['size'][$i];

            $image = $this->_uploadImage('file', './uploads/products/');

            if (!empty($image)) {
                $gallery_data[] = [
                    'product_id' => $id,
                    'image'      => $image
                ];
            }
        }

        if (!empty($gallery_data)) {
            $this->AdminModel->insertGallery($gallery_data);
        }
    }

    // ================= TIER PRICING =================
    $this->AdminModel->deleteTierPricing($id);

    $tier_min   = $this->input->post('tier_min');
    $tier_max   = $this->input->post('tier_max');
    $tier_price = $this->input->post('tier_price');

    $tier_data = [];

    if (!empty($tier_price) && is_array($tier_price)) {

        for ($i = 0; $i < count($tier_price); $i++) {

            if (!empty($tier_price[$i])) {

                $tier_data[] = [
                    'product_id' => $id,
                    'min_qty'    => isset($tier_min[$i]) ? $tier_min[$i] : 0,
                    'max_qty'    => isset($tier_max[$i]) ? $tier_max[$i] : 0,
                    'price'      => $tier_price[$i]
                ];
            }
        }

        if (!empty($tier_data)) {
            $this->AdminModel->insertTierPricing($tier_data);
        }
    }

    // ================= TRANSACTION FINAL =================
    if ($this->db->trans_status() === FALSE) {

        $this->db->trans_rollback();
        $this->session->set_flashdata('message','❌ Update Failed');

    } else {

        $this->db->trans_commit();
        $this->session->set_flashdata('message','✅ Product Updated Successfully');
    }

    redirect('Admin/editProduct/'.$id);
}
public function deleteGalleryImageAjax()
{
    $id = $this->input->post('id');

    if (empty($id)) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid request'
        ]);
        return;
    }

    // Get image row
    $img = $this->db->where('id', $id)
                    ->get('product_gallery')
                    ->row_array();

    if (!$img) {
        echo json_encode([
            'status' => false,
            'message' => 'Image not found'
        ]);
        return;
    }

    // File path
    $filePath = FCPATH . 'uploads/products/' . basename((string)$img['image']);

    // Delete file from server
    if (!empty($img['image']) && file_exists($filePath)) {
        unlink($filePath);
    }

    // Delete DB record
    $this->db->where('id', $id)->delete('product_gallery');

    if ($this->db->affected_rows() > 0) {

        echo json_encode([
            'status' => true,
            'message' => 'Image deleted successfully'
        ]);

    } else {

        echo json_encode([
            'status' => false,
            'message' => 'Failed to delete image'
        ]);
    }
}
public function deleteGallery($product_id)
{
    return $this->db->where('product_id', $product_id)
                    ->delete('product_gallery');
}

public function deleteTierPricing($product_id)
{
    return $this->db->where('product_id', $product_id)
                    ->delete('product_tiers');
}
public function deleteProduct() {
    $id = $this->input->post('product_id');
    
    // Safety check: Make sure an ID was actually posted
    if (!$id) {
        $this->session->set_flashdata('flashError', 'Invalid Product ID');
        ps_safe_redirect_back('Admin');
        return;
    }

    $data = array(
        'status' => '0',
    );

    $status = $this->AdminModel->deleteProduct($id, $data);

    // Check if the update query executed successfully
    if ($status) {
        $this->session->set_flashdata('flashSuccess', 'Product Deleted successfully');
    } else {
        $this->session->set_flashdata('flashError', 'Something Went Wrong');
    }

    ps_safe_redirect_back('Admin/viewProducts');
}
public function getEnquiryDetails(){
	$data = $row = array();
	$records   =   $this->AdminModel->getEnquiryDetails($_POST);
	//print_r($records);die;
	$i = $_POST['start'];
	foreach($records as $row){
		$i++;
		$row_data[]   =   $i;
		$row_data[]   =   html_escape($row->name);
		$row_data[]   =   html_escape($row->email);
		$row_data[]   =   html_escape($row->subject);
		$row_data[]   =   html_escape($row->message);
		$row_data[] = date('d-M-y h:i:s A', strtotime($row->created_at));
		$btn		  =	  "";

		$btn		 .=	  '<a data-bs-target="#deleteOrder" data-bs-toggle="modal"  style="cursor: pointer;" class="link-danger" onClick="delete_work('.$row->id.')"><i class=" las la-trash-alt" title="Delete" style="font-size:27px"></i></a>';
	
		$row_data[]   =   $btn;
		$data[]       =   $row_data;   
		$row_data     =   array();
	}
	$output = array(
		"draw" => $_POST['draw'],
		"recordsTotal" =>$this->AdminModel->getEnquiryDetails($_POST,"filter"),
		"recordsFiltered" => $this->AdminModel->getEnquiryDetails($_POST,"filter"),
		"data" => $data,

	);

	echo json_encode($output);
    }

    public function bankSettings()
    {
        $data['bank'] = $this->SettingsModel->getBankDetails();
        $this->load->view('home/bank_settings', $data);
    }

    public function saveBankSettings()
    {
        $fields = [
            'bank_name'         => trim((string)$this->input->post('bank_name', TRUE)),
            'account_name'      => trim((string)$this->input->post('account_name', TRUE)),
            'account_number'    => trim((string)$this->input->post('account_number', TRUE)),
            'iban'              => trim((string)$this->input->post('iban', TRUE)),
            'swift_code'        => trim((string)$this->input->post('swift_code', TRUE)),
            'branch'            => trim((string)$this->input->post('branch', TRUE)),
            'bank_instructions' => trim((string)$this->input->post('bank_instructions', TRUE)),
        ];

        if ($fields['bank_name'] === '' || $fields['account_name'] === '' || $fields['account_number'] === '') {
            $this->session->set_flashdata('flashError', 'Bank Name, Account Name, and Account Number are required.');
            redirect(base_url('Admin/bankSettings'));
            return;
        }

        $this->SettingsModel->updateSettings($fields);
        $this->session->set_flashdata('flashSuccess', 'Bank Account Details updated successfully!');
        redirect(base_url('Admin/bankSettings'));
    }

    public function orders()
    {
        $data['orders'] = $this->OrderModel->getAllOrders();
        $this->load->view('home/orders_list', $data);
    }

    public function updateOrderStatus()
    {
        $id = (int)$this->input->post('order_id');
        $status = $this->input->post('status', TRUE);
        if ($this->OrderModel->updateOrderStatus($id, $status)) {
            $this->session->set_flashdata('flashSuccess', 'Order status updated.');
        } else {
            $this->session->set_flashdata('flashError', 'Failed to update order status.');
        }
        redirect(base_url('Admin/orders'));
    }

    // ================= STAFF & ROLE MANAGEMENT =================
    public function staff()
    {
        $data['staff'] = $this->StaffModel->getAllStaff();
        $this->load->view('home/staff_list', $data);
    }

    public function addStaff()
    {
        $name     = trim((string)$this->input->post('name', TRUE));
        $username = trim((string)$this->input->post('user_name', TRUE));
        $password = (string)$this->input->post('password');
        $roleId   = (int)$this->input->post('role_id');

        if ($name === '' || $username === '' || strlen($password) < 6 || !in_array($roleId, [1, 2, 3], true)) {
            $this->session->set_flashdata('flashError', 'Valid name, username, password (min 6 chars), and role are required.');
            redirect(base_url('Admin/staff'));
            return;
        }
        if ($this->StaffModel->usernameExists($username)) {
            $this->session->set_flashdata('flashError', 'Username already exists.');
            redirect(base_url('Admin/staff'));
            return;
        }

        $this->StaffModel->createStaff([
            'user_id'   => '0',
            'user_name' => $username,
            'password'  => password_hash($password, PASSWORD_DEFAULT),
            'role_id'   => $roleId,
            'status'    => 1,
            'name'      => $name,
        ]);
        $this->session->set_flashdata('flashSuccess', "Staff account '{$name}' created.");
        redirect(base_url('Admin/staff'));
    }

    public function toggleStaffStatus($id)
    {
        $this->_requirePost('Admin/staff');
        if ($this->StaffModel->toggleStatus($id, $this->currentUserId)) {
            $this->session->set_flashdata('flashSuccess', 'Staff status updated.');
        } else {
            $this->session->set_flashdata('flashError', 'Cannot update status for this account.');
        }
        redirect(base_url('Admin/staff'));
    }

    // ================= EXPENSES & PROFIT ENGINE =================
    public function expenses()
    {
        $month = $this->input->get('month', TRUE) ?: date('Y-m');
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }
        $data['selected_month'] = $month;
        $data['expenses']       = $this->OperationsModel->getExpenses($month);
        $data['templates']      = $this->OperationsModel->getRecurringTemplates();
        $data['summary']        = $this->OperationsModel->getMonthlySummary($month, $this->currentUserId, $this->currentRoleId);
        $this->load->view('home/expenses_list', $data);
    }

    public function addExpense()
    {
        $title       = trim((string)$this->input->post('title', TRUE));
        $category    = trim((string)$this->input->post('category', TRUE)) ?: 'General';
        $expenseType = $this->input->post('expense_type', TRUE) === 'monthly_recurring' ? 'monthly_recurring' : 'daily';
        $amount      = (float)$this->input->post('amount');
        $date        = $this->input->post('expense_date', TRUE) ?: date('Y-m-d');
        $isTemplate  = (int)$this->input->post('save_as_template') === 1 ? 1 : 0;
        $notes       = trim((string)$this->input->post('notes', TRUE));

        if ($title === '' || $amount <= 0) {
            $this->session->set_flashdata('flashError', 'Expense title and positive amount are required.');
            redirect(base_url('Admin/expenses'));
            return;
        }

        // Save actual expense entry for the month
        $this->OperationsModel->addExpense([
            'title'                 => $title,
            'category'              => $category,
            'expense_type'          => $expenseType,
            'amount'                => $amount,
            'expense_date'          => $date,
            'is_recurring_template' => 0,
            'notes'                 => $notes,
            'recorded_by'           => $this->currentUserId,
        ]);

        // Optionally also save as a recurring monthly template
        if ($isTemplate === 1 && $expenseType === 'monthly_recurring') {
            $this->OperationsModel->addExpense([
                'title'                 => $title,
                'category'              => $category,
                'expense_type'          => 'monthly_recurring',
                'amount'                => $amount,
                'expense_date'          => $date,
                'is_recurring_template' => 1,
                'notes'                 => $notes,
                'recorded_by'           => $this->currentUserId,
            ]);
        }

        $this->session->set_flashdata('flashSuccess', 'Expense recorded.');
        redirect(base_url('Admin/expenses?month=' . substr($date, 0, 7)));
    }

    public function applyRecurringExpenses()
    {
        $month = $this->input->post('month', TRUE) ?: date('Y-m');
        $count = $this->OperationsModel->applyRecurringForMonth($month, $this->currentUserId);
        $this->session->set_flashdata('flashSuccess', "Applied {$count} recurring monthly expense(s) to {$month}.");
        redirect(base_url('Admin/expenses?month=' . $month));
    }

    public function deleteExpense($id)
    {
        $this->_requirePost('Admin/expenses');
        $month = $this->input->get('month', TRUE) ?: date('Y-m');
        $this->OperationsModel->deleteExpense($id);
        $this->session->set_flashdata('flashSuccess', 'Expense deleted.');
        redirect(base_url('Admin/expenses?month=' . $month));
    }
}
