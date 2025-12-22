<?php


class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
    }

    public function index()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }


        // Handle POST request (form submission)
        if ($this->input->method() === 'post') {
            $this->login();
            return;
        }

        $data = array(
            'remembered_email' => $this->session->userdata('remember_me_username') ?? '',
            'remembered_password' => $this->session->userdata('remember_me_password') ?? '',
            'is_remembered' => $this->session->userdata('admin_remember_me') ?? FALSE,
        );

        // Show login form with remember me data
        $this->load->view('admin/admin-login', $data);
    }

    private function login()
    {
        // Get form data
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
        $remember_me = $this->input->post('remember_me', TRUE);

        // Validate inputs
        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Please fill in all fields');
            redirect('admin');
            return;
        }

        // Hardcoded credentials
        $valid_email = 'dr.manoj@jeevankajal.org';
        $valid_password = 'DrManoj!!0109';

        // Verify credentials
        if ($username === $valid_email && $password === $valid_password) {
            // Set session data
            $session_data = array(
                'admin_id' => 1,
                'admin_username' => $username,
                'admin_email' => $username,
                'admin_logged_in' => TRUE,
                'admin_remember_me' => $remember_me ? TRUE : FALSE
            );
            if ($remember_me) {
                $session_data['remember_me_username'] = $username;
                $session_data['remember_me_password'] = $password;
            }
            $this->session->set_userdata($session_data);

            $this->session->set_flashdata('success', 'Login successful! Welcome back, Dr. Manoj.');
            $this->session->set_flashdata('remember_me', $remember_me ? TRUE : FALSE);
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid email or password');
            redirect('admin');
        }
    }

    public function logout()
    {
        // Destroy session
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_username');
        $this->session->unset_userdata('admin_logged_in');
        $this->session->sess_destroy();

        // Delete remember me cookie
        delete_cookie('admin_remember');

        $this->session->set_flashdata('success', 'You have been logged out successfully.');
        redirect('admin');
    }

    public function dashboard()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $this->session->set_flashdata('error', 'Please login to access the dashboard');
            redirect('admin');
        }

        $this->load->view('admin/admin-dashboard');
    }

    public function addCampaign()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Validate campaign name
        $campaignName = $this->input->post('campaign_name', TRUE);

        if (empty($campaignName)) {
            $message = array(
                'status' => 'error',
                'message' => 'Campaign name is required'
            );
            echo json_encode($message);
            return;
        }

        // campaign name without spaces 
        $campaignNameWithoutSpaces = str_replace(' ', '_', $campaignName);

        // Prepare campaign data
        $campaign_data = array(
            'campaign_uid' => uniqid('cmp_'),
            'campaign_name' => $campaignName,
            'campaign_addedon' => date('Y-m-d H:i:s'),
            'campaign_addedby' => 'ADMIN'

        );

        // Insert campaign into database
        $campaignData = $this->Admin_model->insertCampaign($campaign_data);
        $campaignUid = $campaignData['campaign_uid'];
        $campaign_id = $campaignData['campaign_id'];

        if (!$campaignUid) {
            $message = array(
                'status' => 'error',
                'message' => 'Failed to create campaign'
            );
            echo json_encode($message);
            return;
        }

        // Handle image uploads if present
        if (!empty($_FILES['campaign_images']['name'][0])) {
            // Create directory for campaign images
            $upload_path = './uploads/campaigns/' . $campaignUid . '/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            // Configure upload
            $this->load->library('upload');
            $files = $_FILES['campaign_images'];
            $uploaded_images = array();

            $thumbnailPath = '';
            // Loop through each file
            for ($i = 0; $i < count($files['name']); $i++) {
                if (!empty($files['name'][$i])) {
                    $_FILES['image']['name'] = $files['name'][$i];
                    $_FILES['image']['type'] = $files['type'][$i];
                    $_FILES['image']['tmp_name'] = $files['tmp_name'][$i];
                    $_FILES['image']['error'] = $files['error'][$i];
                    $_FILES['image']['size'] = $files['size'][$i];

                    $config['upload_path'] = $upload_path;
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $config['max_size'] = 0; // No size limit on upload

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('image')) {
                        $upload_data = $this->upload->data();
                        $file_path = $upload_data['full_path'];

                        // Compress image if it's an image file and larger than 5MB
                        if (in_array(strtolower($upload_data['file_ext']), array('.jpg', '.jpeg', '.png', '.gif'))) {
                            $file_size_mb = $upload_data['file_size'] / 1024; // Size in MB

                            if ($file_size_mb > 5) {
                                $this->compressImage($file_path, $file_path, $upload_data['file_ext'], 5);
                            }
                        }

                        $uploaded_images[] = array(
                            'campaign_image_uid' => uniqid('cimg_'),
                            'campaign_idcampaign' => $campaign_id,
                            'campaign_image_url' => 'uploads/campaigns/' . $campaignUid . '/' . $upload_data['file_name'],
                            'campaign_image_addedon' => date('Y-m-d H:i:s'),
                            'campaign_image_position' => $i + 1,
                            'campaign_image_status' => 'ACTIVE',
                        );

                        if (empty($thumbnailPath)) {
                            // first image is thumbnail
                            $thumbnailPath = 'uploads/campaigns/' . $campaignUid . '/' . $upload_data['file_name'];
                        }
                    }
                }
            }

            // Save image records to database if any uploaded
            if (!empty($uploaded_images)) {
                $this->Admin_model->insertCampaignImages($uploaded_images);
            }

            if (!empty($thumbnailPath)) {
                // update campaign thumbnail
                $this->db->where('idcampaign', $campaign_id);
                $this->db->update('campaigns', array('campaign_thumbnail' => $thumbnailPath, 'campaign_modifiedon' => date('Y-m-d H:i:s'), 'campaign_modifiedby' => 'ADMIN'));
            }
        }

        // return api response
        $message = array(
            'status' => 'success',
            'message' => 'Campaign created successfully',
            'campaign_uid' => $campaignUid
        );

        echo json_encode($message);
        return;
    }

    public function getCampaigns()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Fetch campaigns from database
        $this->load->model('Admin_model');
        $campaigns = $this->Admin_model->get_all_campaigns();

        $message = array(
            'status' => 'success',
            'campaigns' => $campaigns
        );

        header('Content-Type: application/json');
        echo json_encode($message);
    }

    public function deleteCampaign($campaign_uid)
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            header('Content-Type: application/json');
            echo json_encode($message);
            return;
        }

        if (empty($campaign_uid)) {
            $message = array(
                'status' => 'error',
                'message' => 'Campaign UID is required'
            );
            header('Content-Type: application/json');
            echo json_encode($message);
            return;
        }

        // Delete campaign and its images
        $this->load->model('Admin_model');
        $result = $this->Admin_model->delete_campaign($campaign_uid);

        if ($result) {
            $message = array(
                'status' => 'success',
                'message' => 'Campaign deleted successfully'
            );
        } else {
            $message = array(
                'status' => 'error',
                'message' => 'Failed to delete campaign'
            );
        }

        echo json_encode($message);
    }

    public function getCampaignImages($campaign_id)
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Get campaign_id from query parameter
        // $campaign_id = $this->input->get('campaign_id', TRUE);

        if (empty($campaign_id)) {
            $message = array(
                'status' => 'error',
                'message' => 'Campaign ID is required'
            );
            echo json_encode($message);
            return;
        }

        // Fetch campaign images from database
        $this->load->model('Admin_model');
        $images = $this->Admin_model->get_campaign_images($campaign_id);

        $message = array(
            'status' => 'success',
            'campaign_id' => $campaign_id,
            'images' => $images
        );

        echo json_encode($message);
    }

    public function updateCampaignStatus()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Get image_id and status from POST data
        $image_id = $this->input->post('image_id', TRUE);
        $status = $this->input->post('status', TRUE);

        if (empty($image_id) || empty($status)) {
            $message = array(
                'status' => 'error',
                'message' => 'Image ID and status are required'
            );
            echo json_encode($message);
            return;
        }

        // Validate status value
        $valid_statuses = array('ACTIVE', 'INACTIVE');
        if (!in_array(strtoupper($status), $valid_statuses)) {
            $message = array(
                'status' => 'error',
                'message' => 'Invalid status value. Must be ACTIVE or INACTIVE'
            );
            echo json_encode($message);
            return;
        }

        // Update image status
        $this->load->model('Admin_model');
        $result = $this->Admin_model->updateCampaignImageStatus($image_id, strtoupper($status));

        if ($result) {
            $message = array(
                'status' => 'success',
                'message' => 'Image status updated successfully'
            );
        } else {
            $message = array(
                'status' => 'error',
                'message' => 'Failed to update image status'
            );
        }

        echo json_encode($message);
    }

    public function deleteCampaignImage($image_id = null)
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Get image_id from parameter or POST data
        if (empty($image_id)) {
            $image_id = $this->input->post('image_id', TRUE);
        }

        if (empty($image_id)) {
            $message = array(
                'status' => 'error',
                'message' => 'Image ID is required'
            );
            echo json_encode($message);
            return;
        }

        // Delete image from database
        $this->load->model('Admin_model');
        $result = $this->Admin_model->deleteCampaignImage($image_id);

        if ($result) {
            // TODO: Optionally delete the physical file from uploads folder
            $message = array(
                'status' => 'success',
                'message' => 'Image deleted successfully'
            );
        } else {
            $message = array(
                'status' => 'error',
                'message' => 'Failed to delete image'
            );
        }

        echo json_encode($message);
    }

    public function getUsers()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Fetch users from database
        $this->load->model('Admin_model');
        $users = $this->Admin_model->get_all_users();

        $message = array(
            'status' => 'success',
            'users' => $users
        );

        echo json_encode($message);
    }

    public function toggleUserStatus()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Get user_id and status from POST data
        $user_id = $this->input->post('user_id', TRUE);
        $status = $this->input->post('status', TRUE);

        if (empty($user_id) || empty($status)) {
            $message = array(
                'status' => 'error',
                'message' => 'User ID and status are required'
            );
            echo json_encode($message);
            return;
        }

        // Validate status value
        $valid_statuses = array('ACTIVE', 'INACTIVE');
        if (!in_array(strtoupper($status), $valid_statuses)) {
            $message = array(
                'status' => 'error',
                'message' => 'Invalid status value. Must be ACTIVE or INACTIVE'
            );
            echo json_encode($message);
            return;
        }

        // Update user status
        $this->load->model('Admin_model');
        $result = $this->Admin_model->updateUserStatus($user_id, strtoupper($status));

        if ($result) {
            $message = array(
                'status' => 'success',
                'message' => 'User status updated successfully'
            );
        } else {
            $message = array(
                'status' => 'error',
                'message' => 'Failed to update user status'
            );
        }

        echo json_encode($message);
    }

    public function deleteUser($user_id = null)
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Get user_id from parameter or POST data
        if (empty($user_id)) {
            $user_id = $this->input->post('user_id', TRUE);
        }

        if (empty($user_id)) {
            $message = array(
                'status' => 'error',
                'message' => 'User ID is required'
            );
            echo json_encode($message);
            return;
        }

        // Delete user from database
        $this->load->model('Admin_model');
        $result = $this->Admin_model->deleteUser($user_id);

        if ($result) {
            $message = array(
                'status' => 'success',
                'message' => 'User deleted successfully'
            );
        } else {
            $message = array(
                'status' => 'error',
                'message' => 'Failed to delete user'
            );
        }

        echo json_encode($message);
    }

    private function compressImage($source, $destination, $file_ext, $target_size_mb = 2)
    {
        $target_size_bytes = $target_size_mb * 1024 * 1024; // Convert MB to bytes
        $quality = 90; // Start with high quality

        // Get image info
        $info = getimagesize($source);
        if ($info === false) {
            return false;
        }

        $mime = $info['mime'];

        // Create image resource based on file type
        switch (strtolower($file_ext)) {
            case '.jpg':
            case '.jpeg':
                $image = imagecreatefromjpeg($source);
                break;
            case '.png':
                $image = imagecreatefrompng($source);
                break;
            case '.gif':
                $image = imagecreatefromgif($source);
                break;
            default:
                return false;
        }

        if (!$image) {
            return false;
        }

        // Get original dimensions
        $width = imagesx($image);
        $height = imagesy($image);

        // Try compression with quality reduction first
        $temp_file = $destination . '.tmp';

        while ($quality > 10) {
            // Save with current quality
            switch (strtolower($file_ext)) {
                case '.jpg':
                case '.jpeg':
                    imagejpeg($image, $temp_file, $quality);
                    break;
                case '.png':
                    // PNG compression level (0-9, where 9 is maximum compression)
                    $png_quality = round((100 - $quality) / 11);
                    imagepng($image, $temp_file, $png_quality);
                    break;
                case '.gif':
                    imagegif($image, $temp_file);
                    break;
            }

            // Check file size
            if (file_exists($temp_file) && filesize($temp_file) <= $target_size_bytes) {
                // Success! Replace original with compressed version
                rename($temp_file, $destination);
                imagedestroy($image);
                return true;
            }

            // Reduce quality for next attempt
            $quality -= 10;
        }

        // If quality reduction isn't enough, try resizing
        $scale = 0.9;
        while ($scale > 0.3) {
            $new_width = round($width * $scale);
            $new_height = round($height * $scale);

            $resized = imagecreatetruecolor($new_width, $new_height);

            // Preserve transparency for PNG and GIF
            if (strtolower($file_ext) === '.png' || strtolower($file_ext) === '.gif') {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

            // Save resized image
            switch (strtolower($file_ext)) {
                case '.jpg':
                case '.jpeg':
                    imagejpeg($resized, $temp_file, 85);
                    break;
                case '.png':
                    imagepng($resized, $temp_file, 6);
                    break;
                case '.gif':
                    imagegif($resized, $temp_file);
                    break;
            }

            imagedestroy($resized);

            // Check file size
            if (file_exists($temp_file) && filesize($temp_file) <= $target_size_bytes) {
                // Success! Replace original with compressed version
                rename($temp_file, $destination);
                imagedestroy($image);
                return true;
            }

            // Reduce scale for next attempt
            $scale -= 0.1;
        }

        // If we still can't get under 2MB, save the best we could do
        if (file_exists($temp_file)) {
            rename($temp_file, $destination);
        }

        imagedestroy($image);
        return true;
    }

    public function addUsers()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'error' => 'unauthorized',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        // Get mobile numbers from POST data
        $mobile_numbers_json = $this->input->post('mobile_numbers');

        if (empty($mobile_numbers_json)) {
            $message = array(
                'status' => 'error',
                'message' => 'Mobile numbers array is required'
            );
            echo json_encode($message);
            return;
        }

        // Decode JSON array
        $mobile_numbers = json_decode($mobile_numbers_json, true);

        if (!is_array($mobile_numbers)) {
            $message = array(
                'status' => 'error',
                'message' => 'Invalid mobile numbers format'
            );
            echo json_encode($message);
            return;
        }

        // Validate mobile numbers (10 digits)
        $valid_numbers = array();
        $invalid_numbers = array();
        $existing_numbers = array();
        $added_numbers = array();

        $this->load->model('Admin_model');

        foreach ($mobile_numbers as $mobile) {
            $mobile = trim($mobile);

            // Validate format (10 digits)
            if (!preg_match('/^[0-9]{10}$/', $mobile)) {
                $invalid_numbers[] = $mobile;
                continue;
            }

            // Check if user already exists
            if ($this->Admin_model->userExists($mobile)) {
                $existing_numbers[] = $mobile;
                continue;
            }

            $valid_numbers[] = $mobile;
        }

        // Add valid new users
        if (!empty($valid_numbers)) {
            foreach ($valid_numbers as $mobile) {
                $result = $this->Admin_model->addUser($mobile);
                if ($result) {
                    $added_numbers[] = $mobile;
                }
            }
        }

        // Prepare response
        $message = array(
            'status' => 'success',
            'message' => 'User addition process completed',
            'summary' => array(
                'total_submitted' => count($mobile_numbers),
                'added' => count($added_numbers),
                'already_exists' => count($existing_numbers),
                'invalid' => count($invalid_numbers)
            ),
            'details' => array(
                'added_numbers' => $added_numbers,
                'existing_numbers' => $existing_numbers,
                'invalid_numbers' => $invalid_numbers
            )
        );

        echo json_encode($message);
    }

    public function getPayments()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $message = array(
                'status' => 'error',
                'message' => 'Unauthorized access. Please login as admin.'
            );
            echo json_encode($message);
            return;
        }

        try {
            // Get POST data
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            $page = isset($data['page']) ? (int)$data['page'] : 1;
            $limit = isset($data['limit']) ? (int)$data['limit'] : 20;
            $search = isset($data['search']) ? $data['search'] : '';
            $status = isset($data['status']) ? $data['status'] : '';
            $plan = isset($data['plan']) ? $data['plan'] : '';

            $offset = ($page - 1) * $limit;

            log_message('debug', 'Fetching payments with params: page=' . $page . ', limit=' . $limit . ', search=' . $search . ', status=' . $status . ', plan=' . $plan);

            // Get payments from model
            $result = $this->Admin_model->getPayments($search, $status, $plan, $limit, $offset);

            log_message('debug', 'Payment result: ' . json_encode($result));

            if ($result !== false && isset($result['payments'])) {
                $response = array(
                    'status' => 'success',
                    'payments' => $result['payments'],
                    'total' => $result['total'],
                    'totalPages' => ceil($result['total'] / $limit),
                    'currentPage' => $page
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Failed to fetch payments from database'
                );
            }

            echo json_encode($response);
        } catch (Exception $e) {
            log_message('error', 'Error in getPayments: ' . $e->getMessage());
            $response = array(
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            );
            echo json_encode($response);
        }
    }
}
