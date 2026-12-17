<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Qatar');
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'upload', 'email'));
        $this->load->model('HomeModel');
        $this->load->model('SettingsModel');
        $this->load->model('OrderModel');
    }

    /**
     * Per-IP rate limit for public forms. Records a hit and returns TRUE when the limit is exceeded.
     */
    private function _overLimit($action, $max, $windowSeconds) {
        $bucket = 'form:' . $action . ':' . ps_client_ip();
        if (ps_rate_limited($bucket, $max, $windowSeconds)) {
            return true;
        }
        ps_rate_limit_hit($bucket, $windowSeconds);
        return false;
    }

    private function _commonData() {
        $cart = $this->session->userdata('cart') ?: [];
        return [
            'store_categories' => $this->HomeModel->getAllCategory(),
            'cart_count'       => count($cart),
            'whatsapp_number'  => '97431166554',
            'store_phone'      => '+974 3116 6554',
            'store_email'      => 'printstoreqa@gmail.com',
        ];
    }

    public function index() {
        $data = $this->_commonData();
        $data['banner_images']   = $this->HomeModel->getBanners();
        $data['product_details'] = $this->HomeModel->getProductDetails();
        $data['blog_details']    = $this->HomeModel->getBlogs();
        $this->load->view('users/index', $data);
    }

    public function shop() {
        $data = $this->_commonData();
        $data['product_details'] = $this->HomeModel->getProductDetails();
        $data['active_category'] = null;
        $data['page_title']      = 'All Printing & Photo Products';
        $this->load->view('users/shop', $data);
    }

    public function Category($slugOrId) {
        $data = $this->_commonData();
        $category = is_numeric($slugOrId)
            ? $this->HomeModel->getCategoryById($slugOrId)
            : $this->HomeModel->getCategoryBySlug($slugOrId);

        if (!$category) {
            show_404();
            return;
        }

        $data['active_category'] = $category;
        $data['product_details'] = $this->HomeModel->getCategoryProductDetails($category->id);
        $data['page_title']      = $category->category_name;
        $this->load->view('users/category_products', $data);
    }

    public function view_product($slugOrId) {
        $data = $this->_commonData();
        $product = is_numeric($slugOrId)
            ? $this->HomeModel->getProductById($slugOrId)
            : $this->HomeModel->getProductBySlug($slugOrId);

        if (!$product) {
            show_404();
            return;
        }

        $data['product']          = $product;
        $data['gallery']          = $this->HomeModel->getProductGallery($product->id);
        $data['tiers']            = $this->HomeModel->getProductTierPrices($product->id);
        $data['related_products'] = $this->HomeModel->getCategoryProductDetails($product->category_id);
        $this->load->view('users/view_product', $data);
    }

    public function search() {
        $keyword = trim((string)$this->input->get('search', TRUE));
        $data = $this->_commonData();
        $data['search_keyword']  = $keyword;
        $data['product_details'] = $this->HomeModel->getsearch($keyword);
        $this->load->view('users/search_product', $data);
    }

    public function blog() {
        $data = $this->_commonData();
        $data['blog_details'] = $this->HomeModel->getBlogs();
        $this->load->view('users/blog', $data);
    }

    public function blog_details($id) {
        $data = $this->_commonData();
        $blog = $this->HomeModel->getBlogById($id);
        if (!$blog) {
            show_404();
            return;
        }
        $data['blog']        = $blog;
        $data['recent_blogs'] = $this->HomeModel->getBlogs();
        $this->load->view('users/blog_details', $data);
    }

    public function about_us() {
        $data = $this->_commonData();
        $this->load->view('users/about-us', $data);
    }

    public function contact_us() {
        $data = $this->_commonData();
        $data['product_name'] = $this->input->get('product_name', TRUE);
        $this->load->view('users/contact', $data);
    }

    public function faq() {
        $data = $this->_commonData();
        $this->load->view('users/faq', $data);
    }

    public function quote() {
        $data = $this->_commonData();
        $data['products']         = $this->HomeModel->getProductDetails();
        $data['selected_product'] = $this->input->get('product', TRUE);
        $this->load->view('users/quote', $data);
    }

    public function postEnquiry() {
        if (ps_honeypot_tripped()) {
            // Pretend success so bots get no signal
            $this->session->set_flashdata('flashSuccess', 'Thank you! Your enquiry has been received. We will contact you soon.');
            ps_safe_redirect_back('contact');
        }
        if ($this->_overLimit('enquiry', 5, 3600)) {
            $this->session->set_flashdata('flashError', 'Too many enquiries from your connection. Please try again later or contact us on WhatsApp.');
            ps_safe_redirect_back('contact');
        }
        $name    = trim((string)$this->input->post('your-name', TRUE) ?: $this->input->post('name', TRUE));
        $email   = trim((string)$this->input->post('your-email', TRUE) ?: $this->input->post('email', TRUE));
        $subject = trim((string)$this->input->post('your-subject', TRUE) ?: $this->input->post('subject', TRUE));
        $message = trim((string)$this->input->post('your-message', TRUE) ?: $this->input->post('message', TRUE));

        if ($name === '' || $email === '' || $message === '') {
            $this->session->set_flashdata('flashError', 'Please fill in your name, email, and message.');
            ps_safe_redirect_back('contact');
            return;
        }

        $this->HomeModel->addEnquiry([
            'name'       => $name,
            'email'      => $email,
            'subject'    => $subject !== '' ? $subject : 'Website Enquiry',
            'message'    => $message,
            'status'     => 'New',
            'is_deleted' => 'N',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->_sendGmailNotification(
            'New Enquiry: ' . ($subject ?: 'Website Contact'),
            "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>"
            . "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>"
            . "<p><strong>Subject:</strong> " . htmlspecialchars($subject) . "</p>"
            . "<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>"
        );

        $this->session->set_flashdata('flashSuccess', 'Thank you! Your enquiry has been received. We will contact you soon.');
        ps_safe_redirect_back('contact');
    }

    public function submitQuote() {
        $name    = trim((string)$this->input->post('customer_name', TRUE));
        $phone   = trim((string)$this->input->post('customer_phone', TRUE));
        $email   = trim((string)$this->input->post('customer_email', TRUE));
        $prod    = trim((string)$this->input->post('product_name', TRUE));
        $qty     = max(1, (int)$this->input->post('quantity'));
        $options = trim((string)$this->input->post('options_summary', TRUE));
        $notes   = trim((string)$this->input->post('notes', TRUE));

        if ($name === '' || $phone === '' || $prod === '') {
            $this->session->set_flashdata('flashError', 'Please provide your name, phone/WhatsApp number, and product.');
            redirect(base_url('quote'));
            return;
        }
        if (ps_honeypot_tripped() || $this->_overLimit('quote', 5, 3600)) {
            $this->session->set_flashdata('flashError', 'Too many requests from your connection. Please try again later or contact us on WhatsApp.');
            redirect(base_url('quote'));
            return;
        }

        $artworkFile = $this->_uploadArtwork('artwork');
        $orderNumber = 'QT-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));

        $orderId = $this->OrderModel->createOrder([
            'order_number'     => $orderNumber,
            'customer_name'    => $name,
            'customer_phone'   => $phone,
            'customer_email'   => $email,
            'delivery_address' => '',
            'notes'            => $notes,
            'order_type'       => 'quote',
            'payment_method'   => 'quote',
            'total_amount'     => 0,
            'status'           => 'pending',
        ], [[
            'product_id'      => 0,
            'product_name'    => $prod,
            'quantity'        => $qty,
            'unit_price'      => 0,
            'line_total'      => 0,
            'options_summary' => $options,
            'artwork_file'    => $artworkFile,
        ]]);

        if ($orderId) {
            $this->session->set_flashdata('flashSuccess', "Quote request #{$orderNumber} submitted! You can also send it directly on WhatsApp below.");
            $this->_rememberOrder($orderNumber);
            redirect(base_url('order-success/' . $orderNumber));
        } else {
            $this->session->set_flashdata('flashError', 'Could not submit quote. Please try again or contact us on WhatsApp.');
            redirect(base_url('quote'));
        }
    }

    private function _resolveProductPricing($product, $requestedQty) {
        $moq = max(1, (int)($product->moq ?: 1));
        $qty = max($moq, (int)$requestedQty);

        $unitPrice = (!empty($product->discount_price) && (float)$product->discount_price > 0)
            ? (float)$product->discount_price
            : (float)$product->price;

        if (($product->pricing_type ?? 'fixed') === 'tiered') {
            $tiers = $this->HomeModel->getProductTierPrices($product->id);
            // Sort highest min_qty first so overlapping tier ranges pick the most specific bulk tier
            usort($tiers, function($a, $b) {
                return (int)$b->min_qty <=> (int)$a->min_qty;
            });
            foreach ($tiers as $t) {
                $min = (int)$t->min_qty;
                $max = (int)$t->max_qty;
                if ($qty >= $min && ($max === 0 || $qty <= $max)) {
                    $unitPrice = (float)$t->price;
                    break;
                }
            }
        }

        return [
            'qty'        => $qty,
            'moq'        => $moq,
            'unit_price' => $unitPrice,
        ];
    }

    private function _buildCartSummary($cart) {
        $grandTotal = 0.0;
        $waLines = [];
        foreach ($cart as $item) {
            $sub = (float)$item['unit_price'] * (int)$item['qty'];
            $grandTotal += $sub;
            $waLines[] = "- {$item['product_name']} x {$item['qty']} (QAR " . number_format($sub, 2) . ")"
                . (!empty($item['options']) ? " [{$item['options']}]" : "");
        }
        $waText = "Hello PRINTSTORE! I would like to order:\n"
            . implode("\n", $waLines)
            . "\nTotal: QAR " . number_format($grandTotal, 2);
        return [
            'grand_total'  => $grandTotal,
            'cart_count'   => count($cart),
            'whatsapp_url' => 'https://wa.me/97431166554?text=' . rawurlencode($waText),
        ];
    }

    public function cart() {
        $data = $this->_commonData();
        $cart = $this->session->userdata('cart') ?: [];
        // Refresh prices from live DB on cart view so totals/MOQ are always accurate
        foreach ($cart as $rowId => $item) {
            $product = $this->HomeModel->getProductById($item['product_id']);
            if ($product) {
                $pricing = $this->_resolveProductPricing($product, $item['qty']);
                $cart[$rowId]['qty']            = $pricing['qty'];
                $cart[$rowId]['moq']            = $pricing['moq'];
                $cart[$rowId]['unit_price']     = $pricing['unit_price'];
                $cart[$rowId]['category_image'] = $product->category_image ?? '';
            }
        }
        $this->session->set_userdata('cart', $cart);
        $data['cart']    = $cart;
        $data['summary'] = $this->_buildCartSummary($cart);
        $this->load->view('users/cart', $data);
    }

    public function addToCart() {
        $productId = (int)$this->input->post('product_id');
        $qty       = max(1, (int)$this->input->post('quantity'));
        $size      = trim((string)$this->input->post('size', TRUE));
        $paper     = trim((string)$this->input->post('paper_type', TRUE));
        $color     = trim((string)$this->input->post('color', TRUE));
        $material  = trim((string)$this->input->post('material', TRUE));

        $product = $this->HomeModel->getProductById($productId);
        if (!$product) {
            $this->session->set_flashdata('flashError', 'Product not found.');
            redirect(base_url('shop'));
            return;
        }

        $opts = array_filter([
            $size     ? "Size: $size" : null,
            $paper    ? "Paper: $paper" : null,
            $color    ? "Color: $color" : null,
            $material ? "Material: $material" : null,
        ]);
        $optionsStr = implode(' | ', $opts);

        $artworkMeta = $this->_uploadArtworkMeta('artwork');
        $artworkFile = $artworkMeta ? $artworkMeta['file_name'] : null;
        $artworkName = $artworkMeta ? $artworkMeta['orig_name'] : null;

        $cart = $this->session->userdata('cart') ?: [];

        // Merge if exact same product + variant options exist (unless both have distinct artwork files)
        $matchedRowId = null;
        foreach ($cart as $rId => $existing) {
            if ((int)$existing['product_id'] === (int)$product->id && ($existing['options'] ?? '') === $optionsStr) {
                if (empty($existing['artwork_file']) || empty($artworkFile)) {
                    $matchedRowId = $rId;
                    break;
                }
            }
        }

        if ($matchedRowId !== null) {
            $newQty  = (int)$cart[$matchedRowId]['qty'] + $qty;
            $pricing = $this->_resolveProductPricing($product, $newQty);
            $cart[$matchedRowId]['qty']            = $pricing['qty'];
            $cart[$matchedRowId]['moq']            = $pricing['moq'];
            $cart[$matchedRowId]['unit_price']     = $pricing['unit_price'];
            $cart[$matchedRowId]['category_image'] = $product->category_image ?? '';
            if ($artworkFile) {
                $cart[$matchedRowId]['artwork_file'] = $artworkFile;
                $cart[$matchedRowId]['artwork_name'] = $artworkName;
            }
        } else {
            $pricing = $this->_resolveProductPricing($product, $qty);
            $rowId = 'item_' . bin2hex(random_bytes(5));
            $cart[$rowId] = [
                'row_id'         => $rowId,
                'product_id'     => $product->id,
                'product_name'   => $product->product_name,
                'slug'           => $product->slug,
                'image'          => $product->main_image,
                'category_image' => $product->category_image ?? '',
                'moq'            => $pricing['moq'],
                'qty'            => $pricing['qty'],
                'unit_price'     => $pricing['unit_price'],
                'options'        => $optionsStr,
                'artwork_file'   => $artworkFile,
                'artwork_name'   => $artworkName,
            ];
        }

        $this->session->set_userdata('cart', $cart);
        $this->session->set_flashdata('flashSuccess', htmlspecialchars($product->product_name) . ' added to your cart.');
        redirect(base_url('cart'));
    }

    public function updateCartAjax() {
        $rowId = trim((string)$this->input->post('row_id', TRUE));
        $reqQty = (int)$this->input->post('qty');
        $cart = $this->session->userdata('cart') ?: [];

        if (!isset($cart[$rowId])) {
            $this->output->set_content_type('application/json')
                         ->set_output(json_encode(['status' => false, 'message' => 'Item not found in cart.']));
            return;
        }

        $item = $cart[$rowId];
        $product = $this->HomeModel->getProductById($item['product_id']);
        if ($product) {
            $pricing = $this->_resolveProductPricing($product, $reqQty);
            $cart[$rowId]['qty']        = $pricing['qty'];
            $cart[$rowId]['moq']        = $pricing['moq'];
            $cart[$rowId]['unit_price'] = $pricing['unit_price'];
        } else {
            $moq = max(1, (int)($item['moq'] ?? 1));
            $cart[$rowId]['qty'] = max($moq, $reqQty);
        }

        $this->session->set_userdata('cart', $cart);
        $summary  = $this->_buildCartSummary($cart);
        $updated  = $cart[$rowId];
        $lineTotal = (float)$updated['unit_price'] * (int)$updated['qty'];

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'status'       => true,
            'row_id'       => $rowId,
            'qty'          => (int)$updated['qty'],
            'moq'          => (int)($updated['moq'] ?? 1),
            'unit_price'   => number_format((float)$updated['unit_price'], 2, '.', ''),
            'line_total'   => number_format($lineTotal, 2, '.', ''),
            'grand_total'  => number_format($summary['grand_total'], 2, '.', ''),
            'cart_count'   => $summary['cart_count'],
            'whatsapp_url' => $summary['whatsapp_url'],
            'clamped_moq'  => $reqQty < (int)($updated['moq'] ?? 1),
        ]));
    }

    public function updateCart() {
        $quantities = $this->input->post('qty') ?: [];
        $cart = $this->session->userdata('cart') ?: [];
        foreach ($quantities as $rowId => $q) {
            if (isset($cart[$rowId])) {
                $product = $this->HomeModel->getProductById($cart[$rowId]['product_id']);
                if ($product) {
                    $pricing = $this->_resolveProductPricing($product, (int)$q);
                    $cart[$rowId]['qty']        = $pricing['qty'];
                    $cart[$rowId]['moq']        = $pricing['moq'];
                    $cart[$rowId]['unit_price'] = $pricing['unit_price'];
                } else {
                    $cart[$rowId]['qty'] = max(1, (int)$q);
                }
            }
        }
        $this->session->set_userdata('cart', $cart);
        redirect(base_url('cart'));
    }

    public function updateCartArtwork($rowId) {
        $cart = $this->session->userdata('cart') ?: [];
        if (!isset($cart[$rowId])) {
            redirect(base_url('cart'));
            return;
        }
        $meta = $this->_uploadArtworkMeta('artwork');
        if ($meta) {
            if (!empty($cart[$rowId]['artwork_file']) && is_file(FCPATH . 'uploads/artwork/' . $cart[$rowId]['artwork_file'])) {
                @unlink(FCPATH . 'uploads/artwork/' . $cart[$rowId]['artwork_file']);
            }
            $cart[$rowId]['artwork_file'] = $meta['file_name'];
            $cart[$rowId]['artwork_name'] = $meta['orig_name'];
            $this->session->set_userdata('cart', $cart);
            $this->session->set_flashdata('flashSuccess', 'Artwork updated for ' . htmlspecialchars($cart[$rowId]['product_name']) . '.');
        } else {
            $this->session->set_flashdata('flashError', 'Please select a valid artwork file (PDF, AI, EPS, PSD, PNG, JPG, WEBP, ZIP).');
        }
        redirect(base_url('cart'));
    }

    public function removeCartArtwork($rowId) {
        $cart = $this->session->userdata('cart') ?: [];
        if (isset($cart[$rowId])) {
            if (!empty($cart[$rowId]['artwork_file']) && is_file(FCPATH . 'uploads/artwork/' . $cart[$rowId]['artwork_file'])) {
                @unlink(FCPATH . 'uploads/artwork/' . $cart[$rowId]['artwork_file']);
            }
            $cart[$rowId]['artwork_file'] = null;
            $cart[$rowId]['artwork_name'] = null;
            $this->session->set_userdata('cart', $cart);
            $this->session->set_flashdata('flashSuccess', 'Artwork removed.');
        }
        redirect(base_url('cart'));
    }

    public function clearCart() {
        $this->session->unset_userdata('cart');
        $this->session->set_flashdata('flashSuccess', 'Cart cleared.');
        redirect(base_url('cart'));
    }

    public function removeCart($rowId) {
        $cart = $this->session->userdata('cart') ?: [];
        unset($cart[$rowId]);
        $this->session->set_userdata('cart', $cart);
        redirect(base_url('cart'));
    }

    public function checkout() {
        $data = $this->_commonData();
        $data['cart'] = $this->session->userdata('cart') ?: [];
        if (empty($data['cart'])) {
            $this->session->set_flashdata('flashError', 'Your cart is empty. Please add a product first.');
            redirect(base_url('shop'));
            return;
        }
        $data['bank'] = $this->SettingsModel->getBankDetails();
        $this->load->view('users/checkout', $data);
    }

    public function placeOrder() {
        $cart = $this->session->userdata('cart') ?: [];
        if (empty($cart)) {
            redirect(base_url('shop'));
            return;
        }

        $name    = trim((string)$this->input->post('customer_name', TRUE));
        $phone   = trim((string)$this->input->post('customer_phone', TRUE));
        $email   = trim((string)$this->input->post('customer_email', TRUE));
        $address = trim((string)$this->input->post('delivery_address', TRUE));
        $notes   = trim((string)$this->input->post('notes', TRUE));

        if ($name === '' || $phone === '') {
            $this->session->set_flashdata('flashError', 'Name and Phone / WhatsApp number are required.');
            redirect(base_url('checkout'));
            return;
        }
        if (ps_honeypot_tripped() || $this->_overLimit('order', 10, 3600)) {
            $this->session->set_flashdata('flashError', 'Too many orders from your connection. Please try again later or contact us on WhatsApp.');
            redirect(base_url('checkout'));
            return;
        }

        $total = 0;
        $items = [];
        foreach ($cart as $c) {
            $qty       = (int)$c['qty'];
            $unitPrice = (float)$c['unit_price'];
            $product   = $this->HomeModel->getProductById($c['product_id']);
            if ($product) {
                $pricing   = $this->_resolveProductPricing($product, $qty);
                $qty       = $pricing['qty'];
                $unitPrice = $pricing['unit_price'];
            }
            $line = $unitPrice * $qty;
            $total += $line;
            $items[] = [
                'product_id'      => (int)$c['product_id'],
                'product_name'    => $c['product_name'],
                'quantity'        => $qty,
                'unit_price'      => $unitPrice,
                'line_total'      => $line,
                'options_summary' => $c['options'] ?? '',
                'artwork_file'    => $c['artwork_file'] ?? null,
            ];
        }

        $orderNumber = 'PS-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
        $orderId = $this->OrderModel->createOrder([
            'order_number'     => $orderNumber,
            'customer_name'    => $name,
            'customer_phone'   => $phone,
            'customer_email'   => $email,
            'delivery_address' => $address,
            'notes'            => $notes,
            'order_type'       => 'order',
            'payment_method'   => 'bank_transfer',
            'total_amount'     => $total,
            'status'           => 'pending',
        ], $items);

        if ($orderId) {
            $this->session->unset_userdata('cart');
            $this->_sendGmailNotification(
                "New Bank Transfer Order #{$orderNumber}",
                "<p><strong>Order:</strong> {$orderNumber}</p>"
                . "<p><strong>Customer:</strong> " . htmlspecialchars($name) . " (" . htmlspecialchars($phone) . ")</p>"
                . "<p><strong>Total:</strong> QAR " . number_format($total, 2) . "</p>"
            );
            $this->_rememberOrder($orderNumber);
            redirect(base_url('order-success/' . $orderNumber));
        } else {
            $this->session->set_flashdata('flashError', 'Could not place order. Please try again.');
            redirect(base_url('checkout'));
        }
    }

    /**
     * Remember which orders this visitor placed, so only they can open the confirmation page.
     */
    private function _rememberOrder($orderNumber) {
        $mine = $this->session->userdata('my_orders') ?: [];
        $mine[] = (string)$orderNumber;
        $this->session->set_userdata('my_orders', array_slice(array_values(array_unique($mine)), -20));
    }

    public function orderSuccess($orderNumber) {
        $data = $this->_commonData();
        $mine = $this->session->userdata('my_orders') ?: [];
        // Order numbers are short and guessable, so the page (which shows the customer's
        // name, phone and artwork) is only shown to the session that placed the order.
        if (!in_array((string)$orderNumber, $mine, true)) {
            show_404();
            return;
        }
        $order = $this->OrderModel->getOrderByNumber($orderNumber);
        if (!$order) {
            show_404();
            return;
        }
        $data['order'] = $order;
        $data['bank']  = $this->SettingsModel->getBankDetails();
        $this->load->view('users/order_success', $data);
    }

    private function _uploadArtworkMeta($fieldName) {
        if (empty($_FILES[$fieldName]['name'])) {
            return null;
        }
        // Limit anonymous uploads to 30 files per hour per IP to protect disk space
        if ($this->_overLimit('artwork', 30, 3600)) {
            return null;
        }
        $dir = FCPATH . 'uploads/artwork/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        $config = [
            'upload_path'   => $dir,
            'allowed_types' => 'pdf|ai|eps|psd|png|jpg|jpeg|webp|zip',
            'max_size'      => 20480,
            'encrypt_name'  => TRUE,
        ];
        $this->upload->initialize($config);
        if ($this->upload->do_upload($fieldName)) {
            $up = $this->upload->data();
            return [
                'file_name' => $up['file_name'],
                'orig_name' => $up['orig_name'] ?? $up['client_name'] ?? $up['file_name'],
            ];
        }
        return null;
    }

    private function _uploadArtwork($fieldName) {
        $meta = $this->_uploadArtworkMeta($fieldName);
        return $meta ? $meta['file_name'] : null;
    }

    private function _sendGmailNotification($subject, $htmlBody) {
        $smtpUser = getenv('SMTP_USER') ?: '';
        $smtpPass = getenv('SMTP_PASS') ?: '';
        if ($smtpUser === '' || $smtpPass === '') {
            return false; // Skip silently until SMTP env credentials are configured
        }
        $this->email->initialize([
            'protocol'    => 'smtp',
            'smtp_host'   => 'smtp.gmail.com',
            'smtp_port'   => 587,
            'smtp_user'   => $smtpUser,
            'smtp_pass'   => $smtpPass,
            'smtp_crypto' => 'tls',
            'mailtype'    => 'html',
            'charset'     => 'utf-8',
            'newline'     => "\r\n",
        ]);
        $this->email->from($smtpUser, 'PRINTSTORE PHOTO & PRINTING STUDIO');
        $this->email->to('printstoreqa@gmail.com');
        $this->email->subject($subject);
        $this->email->message($htmlBody);
        return @$this->email->send();
    }
}
