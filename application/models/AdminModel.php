<?php
class AdminModel extends CI_Model {
    protected $table = 'categories';

		function __construct(){

			parent::__construct();


		}
	public function insertProduct($data)
	{
		$this->db->insert('products', $data);
		return $this->db->insert_id();
	}

	public function insertGallery($data)
	{
		return $this->db->insert_batch('product_gallery', $data);
	}

	public function insertTierPricing($data)
	{
		return $this->db->insert_batch('product_tier_prices', $data);
	}
		
	public function addStaff($data,$data1){
			$query = $this->db->insert('tbl_staff',$data);
			$user_id=$this->db->insert_id();
			$data1['user_id']=$user_id;
			$query = $this->db->insert('tbl_users',$data1);
			return $this->db->insert_id();
		}
    public function _get_datatables_query($post_data,$table,$column_search,$column_order,$order){
	$this->db->from($table);
	$i = 0;
	foreach($column_search as $item){
		if($post_data['search']['value']){
			if($i===0){
				$this->db->group_start();
				$this->db->like($item, $post_data['search']['value']);
			}else{
				$this->db->or_like($item, $post_data['search']['value']);
			}
			if(count($column_search) - 1 == $i){
				$this->db->group_end();
			}
		}
		$i++;
	}
	if(isset($post_data['order'])){
		$this->db->order_by($column_order[$post_data['order']['0']['column']], $post_data['order']['0']['dir']);
	}else if(isset($order)){
		if(count($order)==1)
		{
			$this->db->order_by(key($order), $order[key($order)]);
		}    
		else if(count($order)>1)
		{   
			foreach($order as $key => $value)
			{   
				$this->db->order_by($key, $value);
			}
		}
	}
 }
 public function addBanner($data){
		if (empty($_FILES['banner']['name']) || !is_array($_FILES['banner']['name'])) {
			return false;
		}
		$uploadDir = FCPATH . 'assets/uploads/banner_images/';
		if (!is_dir($uploadDir)) {
			@mkdir($uploadDir, 0755, true);
		}
		$allowedExt  = ['jpg', 'jpeg', 'png', 'webp'];
		$allowedMime = ['image/jpeg', 'image/png', 'image/webp'];
		$finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
		$saved = 0;
		$cnt = count($_FILES['banner']['name']);
		for ($j = 0; $j < $cnt; $j++) {
			if (empty($_FILES['banner']['name'][$j]) || (int)$_FILES['banner']['error'][$j] !== UPLOAD_ERR_OK) {
				continue;
			}
			$tmp = $_FILES['banner']['tmp_name'][$j];
			$ext = strtolower(pathinfo(basename($_FILES['banner']['name'][$j]), PATHINFO_EXTENSION));
			$mime = $finfo ? finfo_file($finfo, $tmp) : '';
			// Only real images with an image extension are accepted
			if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true) || @getimagesize($tmp) === false) {
				continue;
			}
			$image = 'banner' . time() . $j . '_' . bin2hex(random_bytes(4)) . '.' . ($ext === 'jpeg' ? 'jpg' : $ext);
			if (move_uploaded_file($tmp, $uploadDir . $image)) {
				$this->db->insert('tbl_banner_images', ['banner' => $image]);
				$saved++;
			}
		}
		if ($finfo) {
			finfo_close($finfo);
		}
		return $saved > 0;
 }	
public function getProductDetails($product_id)
{
    return $this->db->where('id', $product_id)
                    ->get('products')
                    ->row_array();
}
public function getProductGallery($product_id)
{
    return $this->db->where('product_id', $product_id)
                    ->get('product_gallery')
                    ->result_array();
}
public function getTierPricing($product_id)
{
    return $this->db->where('product_id', $product_id)
                    ->get('product_tier_prices')
                    ->result_array();
}
public function deleteTierPricing($product_id)
{
    return $this->db->where('product_id', $product_id)
                    ->delete('product_tier_prices');
}
 	public function deleteBanner($id){
		$this->db->where('id', $id);
		return $this->db->delete('tbl_banner_images');
	}

 

	public function editProduct($id,$data){
	$this->db->where('id',$id);
	$query = $this->db->update('tbl_products',$data);
	return $query ;
	}


public function allProducts($postData = null, $type = '')
{
    $this->db->select('
        p.id,
        p.product_name,
        p.product_type,
        p.slug,
        p.pricing_type,
        p.price,
        p.discount_price,
        p.moq,
        p.turnaround_time,
        p.main_image,
        p.status,
        c.category_name
    ');

    $this->db->from('products p');
    $this->db->join('categories c', 'c.id = p.category_id', 'left');

    // Search
    if (!empty($postData['search']['value'])) {

        $search = $postData['search']['value'];

        $this->db->group_start();
        $this->db->like('p.product_name', $search);
        $this->db->or_like('p.product_type', $search);
        $this->db->or_like('p.slug', $search);
        $this->db->or_like('c.category_name', $search);
        $this->db->where('p.status', 1);
        $this->db->group_end();
    }

    // Ordering
    $columns = array(
        '',
        'p.product_name',
        'c.category_name',
        'p.slug',
        'p.price',
        'p.moq',
        'p.turnaround_time',
        'p.status'
    );

    if (isset($postData['order'])) {

        $columnIndex = $postData['order'][0]['column'];
        $direction   = $postData['order'][0]['dir'];

        if (isset($columns[$columnIndex]) && $columns[$columnIndex] != '') {
            $this->db->order_by($columns[$columnIndex], $direction);
        } else {
            $this->db->order_by('p.id', 'DESC');
        }

    } else {

        $this->db->order_by('p.id', 'DESC');

    }

    // Return Total Filtered Records
    if ($type == "filter") {

        return $this->db->count_all_results();

    }

    // Pagination
    if ($postData['length'] != -1) {
        $this->db->limit($postData['length'], $postData['start']);
    }

    return $this->db->get()->result();
}
	public function allDriverWorkDetails($post_data,$filter=""){ 
	$column_search  =   array('t2.staff_name','t2.phone_number');
	$column_order   =   array(null,'t2.staff_name','t2.phone_number',null,null,null,null,null);
	$order          =   array('t1.user_id' => 'DESC');
	$table          =   "tbl_daily_production t1";
	$this->_get_datatables_query($post_data,$table,$column_search,$column_order,$order);
	if($post_data['length'] != -1 && $filter == "")
	{
		$this->db->limit($post_data['length'], $post_data['start']);
	}
	if (isset($post_data['from_date']) && $post_data['from_date'] != '') {
         $start_date = date('Y-m-d', strtotime($post_data['from_date']));
        $this->db->where('t1.created_at >=',$start_date );
    }
    if (isset($post_data['to_date']) && $post_data['to_date'] != '') {
        $end_date = date('Y-m-d', strtotime($post_data['to_date']));
        $this->db->where('t1.created_at <=', $end_date);
    }
    if (isset($post_data['custom_staff_id']) && $post_data['custom_staff_id'] != '') {
        $this->db->where('t1.user_id', $post_data['custom_staff_id']); 
    }
    if (isset($post_data['custom_search']) && $post_data['custom_search'] != '') {
        $custom_search = $post_data['custom_search'];
        $this->db->group_start();
        $this->db->like('t2.staff_name', $custom_search);
        $this->db->or_like('t2.phone_number', $custom_search);
        $this->db->group_end();
    }
    $this->db->select('t1.user_id,t1.id, t1.produced_kg, t1.commision, t1.total_amount, t1.date, t2.staff_name, t2.phone_number');
	$this->db->join('tbl_staff t2', 't2.id = t1.user_id');
	$this->db->where('t2.category',1);
	if($filter == "filter")
	{
		return $this->db->count_all_results();
	}
	$res1 = $this->db->get()->result();
	return $res1;
    }
	public function add_category($data)
	{
		return $this->db->insert('categories', $data);
	}
 
    /**
     * Make sure a slug is unique by appending -1, -2, etc. if needed
     *
     * @param string $slug
     * @return string
     */
    public function get_unique_slug($slug)
    {
        $original = $slug;
        $count    = 0;
 
        while ($this->slug_exists($slug)) {
            $count++;
            $slug = $original . '-' . $count;
        }
 
        return $slug;
    }
 
    /**
     * Check if a slug already exists in the table
     *
     * @param string $slug
     * @return bool
     */
    public function slug_exists($slug)
    {
        $this->db->where('seo_slug', $slug);
        $query = $this->db->get($this->table);
        return $query->num_rows() > 0;
    }
 
    /**
     * Get all categories (used to populate the Parent Category dropdown)
     * Excludes a given ID if editing, so a category can't be its own parent
     *
     * @param int|null $exclude_id
     * @return array
     */
    public function get_all_categories($exclude_id = null)
    {
        if ($exclude_id !== null) {
            $this->db->where('id !=', $exclude_id);
        }
        $this->db->order_by('sort_order', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result_array();
    }
 
    /**
     * Get a single category by ID
     *
     * @param int $id
     * @return array|null
     */
    public function get_category($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row_array();
    }
 
    /**
     * Get a single category by slug (useful for frontend SEO URL routing)
     *
     * @param string $slug
     * @return array|null
     */
    public function get_category_by_slug($slug)
    {
        $this->db->where('seo_slug', $slug);
        $this->db->where('status', 1);
        $query = $this->db->get($this->table);
        return $query->row_array();
    }
 
    /**
     * Update an existing category
     *
     * @param int   $id
     * @param array $data
     * @return bool
     */
    public function update_category($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
 
    /**
     * Delete a category
     *
     * @param int $id
     * @return bool
     */
    public function delete_category($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
 public function categoryDetails($post_data, $filter = "")
{
    $column_search = array('category_name', 'status', 'seo_slug');
    $column_order  = array(null, 'category_name', 'status', 'sort_order', null);
    $order         = array('id' => 'DESC');
    $table         = "categories";

    $this->_get_datatables_query(
        $post_data,
        $table,
        $column_search,
        $column_order,
        $order
    );

    if ($post_data['length'] != -1 && $filter == "")
    {
        $this->db->limit($post_data['length'], $post_data['start']);
    }

    $this->db->select('
        id,
        category_name,
        parent_id,
        status,
        sort_order,
        seo_slug,
        category_image_colored,
        created_at
    ');

    // Uncomment if you want only active categories
    // $this->db->where('status', 1);

    if ($filter == "filter")
    {
        return $this->db->count_all_results();
    }

    $query = $this->db->get();
    return $query->result();
}
	public function getCategoryDetails($id){
    $this->db->where('id', $id);
    $query = $this->db->get('categories');
    return $query->row(); ;
	}
    public function getstaffDetailsById($id) {
    $this->db->select('t1.staff_name, t1.id, t1.category, t1.phone_number, t2.user_name,t2.password, t3.category_name'); 
    $this->db->join('tbl_users t2', 't1.id = t2.user_id');
    $this->db->join('tbl_category t3', 't1.category = t3.id');
    $this->db->where('t1.id', $id);
    $query = $this->db->get('tbl_staff t1');
    return $query->row();
    }
	public function editCategory($id,$data){
	$this->db->where('id',$id);
	$query = $this->db->update('categories',$data);
	return $query ;
	}
	public function deleteEnquiry($id,$data){
	$this->db->where('id',$id);
	$query = $this->db->update('tbl_enquiries',$data);
	return $query ;
	}
	public function getCategory(){
	$this->db->select('id, category_name');
    $this->db->from('categories');
    $this->db->where('status', 'Active');
    $query = $this->db->get();
    $result = $query->result();
	return $result ;
	}
	public function editStaff($id,$data,$data1){
	$this->db->where('id',$id);
	$query = $this->db->update('tbl_staff',$data);
	$this->db->where('user_id',$id);
	$query = $this->db->update('tbl_users',$data1);
	return true;
    }
  	public function addBlog($data){
		$query = $this->db->insert('tbl_blog',$data);
		return true;
	}
  	public function addBannerList($data){
		$query = $this->db->insert('tbl_banner',$data);
		return true;
	}
	public function getBlogList($post_data,$filter=""){

		$column_search  =   array('a.id','a.image','a.heading','a.shot_description','a.status');
        $column_order   =   array(null,'a.image','a.heading','a.shot_description','a.status',null);
        $order          =   array('a.id' => 'DESC');
        $table          =   "tbl_blog a";
	    $this->_get_datatables_query($post_data,$table,$column_search,$column_order,$order);
        if($post_data['length'] != -1 && $filter == "")
		{
			$this->db->limit($post_data['length'], $post_data['start']);
		}
		$this->db->where('a.is_deleted','N');
        $this->db->order_by('a.id', 'DESC');
        if($filter == "filter")
		{
		return $this->db->count_all_results();
		}
		$res1 = $this->db->get()->result();
        return $res1;
	}
	public function editBlog($id,$data){
	    $this->db->where('id',$id);
		$query = $this->db->update('tbl_blog',$data);
		return true ;
	}
  	public function deleteBlog($id,$data){
	$this->db->where('id',$id);
	$query = $this->db->update('tbl_blog',$data); 
	return $query ;
	}
	public function getBannerList($post_data,$filter=""){

		$column_search  =   array('a.id','a.image','a.heading','a.shot_description','a.status');
        $column_order   =   array(null,'a.image','a.heading','a.shot_description','a.status',null);
        $order          =   array('a.id' => 'DESC');
        $table          =   "tbl_banner a";
	    $this->_get_datatables_query($post_data,$table,$column_search,$column_order,$order);
        if($post_data['length'] != -1 && $filter == "")
		{
			$this->db->limit($post_data['length'], $post_data['start']);
		}
		$this->db->where('a.is_deleted','N');
        $this->db->order_by('a.id', 'DESC');
        if($filter == "filter")
		{
		return $this->db->count_all_results();
		}
		$res1 = $this->db->get()->result();
        return $res1;
	}
	public function editBanner($id,$data){
	    $this->db->where('id',$id);
		$query = $this->db->update('tbl_banner',$data);
		return true ;
	}
  	public function deleteBannerList($id,$data){
	$this->db->where('id',$id);
	$query = $this->db->update('tbl_banner',$data); 
	return $query ;
	}
public function deleteProduct($id, $data) {
    $this->db->where('id', $id);
    // This returns TRUE on success, FALSE on failure
    return $this->db->update('products', $data); 
}
    public function getEnquiryDetails($post_data,$filter=""){ 
	$column_search  =   array('name','email');
	$column_order   =   array(null,'name','email',null);
	$order          =   array('id' => 'DESC');
	$table          =   "tbl_enquiries";
	$this->_get_datatables_query($post_data,$table,$column_search,$column_order,$order);
	if($post_data['length'] != -1 && $filter == "")
	{
		$this->db->limit($post_data['length'], $post_data['start']);
	}
    $this->db->select('id,name,email,subject,message,created_at');  
    $this->db->where('is_deleted','N');  
    $this->db->order_by('id','DESC');  
	if($filter == "filter")
	{
		return $this->db->count_all_results();
	}
	$res1 = $this->db->get()->result();
	return $res1;
    }
}