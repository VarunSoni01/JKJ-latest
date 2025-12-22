<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/images/jkj-logo.png'); ?>" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.8.1/font/bootstrap-icons.min.css"
        rel="stylesheet" />
    <!-- <link rel="stylesheet" href="styles.css"> -->

    <style>
        /* ============= Dashboard Design ============== */

        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            /* background-color: #6675df; */
            background-color: #343a40;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Optional: Add shadow for style */
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: block;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .table-container {
            padding: 20px;
        }

        .table-header {
            background-color: #3f51b5;
            color: white;
        }

        .search-container {
            position: relative;
            margin-bottom: 20px;
            max-width: 400px;
        }

        .search-input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #3f51b5;
            box-shadow: 0 0 0 3px rgba(63, 81, 181, 0.1);
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            font-size: 16px;
            pointer-events: none;
        }

        .btn-custom {
            background-color: #3f51b5;
            color: white;
            border: none;
        }

        .btn-custom:hover {
            background-color: #2c387e;
        }

        .logo {
            width: 80px;
            height: 80px;
        }

        .sidebar a.active {
            /* background-color:white; */
            /* color: #6675df; */
            background-color: #495057;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Optional: Add shadow for style */
        }

        .dashboard-header {
            display: flex;
            flex-direction: row;
            align-items: center;
            /* Vertical alignment */
            justify-content: space-between;
            /* Adjust horizontal spacing between elements */
            height: 60px;
            /* Set a height for the header */
            padding: 0 20px;
            /* Add some padding for spacing */
            background-color: #ffffff;
            /* Optional: Background color for better visibility */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            /* Optional: Add shadow for style */
        }

        .select-all-section {
            display: none;
            flex-direction: row;
            margin-top: 20px;
            margin-left: 20px;
            margin-right: 20px;
            align-items: center;
            /* Vertical alignment */
            justify-content: space-between;
            /* Adjust horizontal spacing between elements */
            height: 60px;
            /* Set a height for the header */
            padding: 0 20px;
            /* Add some padding for spacing */
            background-color: #ffffff;
            /* Optional: Background color for better visibility */
            box-shadow: 0 2px 4px rgba(0.1, 0.1, 0.1, 0.1);
            /* Optional: Add shadow for style */
        }

        /* ============= Add Campaign Design ============== */
        .form-container {
            background-color: #fff;
            padding: 20px 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            /* width: 400px; */
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.5rem;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 0.9rem;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        .name-inputs {
            display: flex;
            gap: 10px;
        }

        .name-inputs input {
            width: calc(50% - 5px);
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        textarea {
            height: 80px;
            resize: none;
        }

        .char-count {
            display: block;
            font-size: 0.8rem;
            color: #aaa;
            margin-top: 5px;
        }

        .file-upload {
            border: 2px dashed #ccc;
            padding: 20px;
            text-align: center;
            color: #aaa;
            font-size: 0.9rem;
            border-radius: 4px;
            cursor: pointer;
        }

        .file-upload:hover {
            border-color: #888;
            background-color: #f4f4f4;
        }

        .submit-btn {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 4px;
            width: 100%;
            font-size: 1rem;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #218838;
        }

        .btn-soft-danger {
            background-color: #ffcccc;
            /* Soft red */
            color: #990000;
            /* Darker text for contrast */
            border-color: #ff9999;
            /* Border slightly darker */
        }

        .btn-soft-danger:hover {
            background-color: #ff9999;
            /* Slightly darker on hover */
            color: #660000;
            border-color: #ff6666;
        }

        @media (max-width: 768px) {
            .sidebar a {
                padding: 8px;
                font-size: 14px;
                min-width: 50px;
                display: flex;
                justify-content: center;
                align-items: center;
                color: inherit;
                text-decoration: none;
            }

            .sidebar a span {
                display: none;
                /* Hides the text inside the links */
            }

            .sidebar a i {
                font-size: 20px;
                /* Adjust the size of the icons if needed */
                margin-right: 0;
            }

            .logo {
                width: 30px;
                height: 30px;
            }

            .action-btn {
                margin-top: 10px;
            }

            .logo-text {
                display: none;
            }

            .table-container {
                padding: 10px;
                width: 93vw;
            }

            .table th,
            .table td {
                font-size: 12px;
                padding: 8px;
            }

            .btn-custom {
                font-size: 12px;
                padding: 5px 10px;
            }

            .pagination {
                justify-content: center;
            }
        }

        /* Spinner overlay */
        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
            /* Initially hidden */
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        /* Allotment Form */
        .allotment-form-container {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        .form-group-allotment {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
        }

        .form-control-allotment {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            /* Ensures padding is included in the width */
        }

        #inputFieldAllotment {
            height: auto;
            /* Adjusts the height of the input field */
            align-items: start;
        }

        .btn-allotment {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .btn-allotment:hover {
            background-color: #0056b3;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.4s;
            border-radius: 22px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 4px;
            bottom: 3px;
            background-color: white;
            transition: 0.4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:checked+.slider:before {
            transform: translateX(18px);
        }

        .switch-container {
            display: flex;
            align-items: center;
            gap: 10px;
            /* Space between label and switch */
        }

        /* Campaign Selector */
        .campaign-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .campaign-card {
            background-color: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .campaign-card:hover {
            transform: translateY(-5px);
        }

        .campaign-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* Link Copy Modal */
        .link-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .link-modal {
            background-color: #fff;
            border-radius: 12px;
            padding: 30px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .link-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .link-modal-header h3 {
            margin: 0;
            color: #333;
            font-size: 20px;
        }

        .link-modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .link-modal-close:hover {
            color: #333;
        }

        .link-modal-body {
            margin-bottom: 20px;
        }

        .link-info {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .link-info p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }

        .link-info strong {
            color: #333;
        }

        .link-input-container {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .link-input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            font-family: monospace;
            background-color: #f8f9fa;
        }

        .copy-link-btn {
            background-color: #3f51b5;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s;
            white-space: nowrap;
        }

        .copy-link-btn:hover {
            background-color: #2c387e;
        }

        .copy-link-btn.copied {
            background-color: #28a745;
        }

        .link-action-buttons {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .whatsapp-btn {
            background-color: #25D366;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .whatsapp-btn:hover {
            background-color: #1fb855;
        }

        .whatsapp-btn i {
            font-size: 18px;
        }

        .link-warning {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 12px;
            border-radius: 4px;
            margin-top: 15px;
        }

        .link-warning p {
            margin: 0;
            color: #856404;
            font-size: 13px;
        }

        .link-warning i {
            color: #ffc107;
            margin-right: 8px;
        }
    </style>
</head>

<body>
    <!-- Spinner overlay -->
    <div class="spinner-overlay" id="spinner-overlay">
        <div class="spinner-border text-light" role="status">
            <!-- <span class="sr-only">Loading...</span> -->
        </div>
    </div>

    <!-- Link Copy Modal -->
    <div class="link-modal-overlay" id="linkModalOverlay">
        <div class="link-modal">
            <div class="link-modal-header">
                <h3><i class="bi bi-link-45deg"></i> User Access Link</h3>
                <button class="link-modal-close" onclick="closeLinkModal()">&times;</button>
            </div>
            <div class="link-modal-body">
                <div class="link-info">
                    <p><strong>Mobile Number:</strong> <span id="modalMobileNumber"></span></p>
                    <p><strong>Generated:</strong> <span id="modalGeneratedTime"></span></p>
                </div>
                <div class="link-input-container">
                    <input type="text" class="link-input" id="generatedLink" readonly>
                    <button class="copy-link-btn" id="copyLinkBtn" onclick="copyLinkToClipboard()">
                        <i class="bi bi-clipboard"></i> Copy
                    </button>
                </div>
                <div class="link-action-buttons">
                    <button class="whatsapp-btn" id="whatsappBtn" onclick="sendViaWhatsApp()">
                        <i class="bi bi-whatsapp"></i> Send via WhatsApp
                    </button>
                </div>
                <div class="link-warning">
                    <p><i class="bi bi-exclamation-triangle-fill"></i> <strong>Important:</strong> This link can only be used once and expires in 24 hours.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid" style="padding: 0px">
        <div style="display: flex; flex-direction: row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="text-center">
                    <img src="<?php echo base_url('assets/images/image.png'); ?>" alt="User Avatar" class="logo mb-3" />
                    <h5 class="logo-text">Jeevan ka Jal</h5>
                </div>
                <hr />
                <a href="?page=campaigns" id="dashboardLink" data-section="dashboard">
                    <i class="bi bi-house-door"></i> <span>Dashboard</span>
                </a>
                <a href="?page=users" id="usersLink" data-section="users">
                    <i class="bi bi-people"></i> <span>Users</span>
                </a>
                <a href="?page=add-campaign" id="addCampaignLink" data-section="addCampaign">
                    <i class="bi bi-plus-circle"></i> <span>Add Campaign</span>
                </a>
                <a href="?page=allot-campaign" id="allotCampaign" data-section="allotment">
                    <i class="bi bi-clipboard-check"></i> <span>Campaign Allotment</span>
                </a>
                <a href="?page=payments" id="paymentsLink" data-section="payments">
                    <i class="bi bi-credit-card"></i> <span>Payments</span>
                </a>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <div class="dashboard-header">
                    <h1 class="page-name" style="margin: 0px">Dashboard</h1>
                    <div style="display: flex; flex-direction: row; align-items: center">
                        <img src="<?php echo base_url('assets/images/image.png'); ?>" style="height: 40px; width: 40px; border-radius: 50%" alt="User Avatar"
                            class="logo" />
                        <p style="
                  font-size: 20px;
                  margin: 0px;
                  margin-left: 10px;
                  margin-right: 10px;
                ">
                            Admin
                        </p>
                    </div>
                </div>

                <div id="selectedCountDiv" class="select-all-section">
                    <div>Selected Rows: <span id="selectedCount">0</span></div>
                    <div>
                        <button class="btn btn-sm btn-soft-danger action-btn" onclick="deleteSelectedRows()">
                            Delete Selected
                        </button>
                    </div>
                </div>

                <div id="selectedUserCountDiv" class="select-all-section">
                    <div>Selected Rows: <span id="selectedUserCount">0</span></div>
                    <div>
                        <button class="btn btn-sm btn-soft-danger action-btn" onclick="deleteUserSelectedRows()">
                            Delete Selected
                        </button>
                    </div>
                </div>

                <!-- All Tables -->
                <div class="table-container">

                    <!-- Choose campaign -->
                    <div class="campaign-selector" id="campaign-selector" style="display: none;">
                        <h2>All Campaigns</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-header">
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAllCampaigns" onclick="toggleSelectAllCampaigns(this)" />
                                        </th>
                                        <th>S.No</th>
                                        <th>Thumbnail</th>
                                        <th>Campaign Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="campaignContainer">
                                    <!-- Campaign rows will be inserted here -->
                                </tbody>
                            </table>
                        </div>
                    </div>



                    <!-- Dashboard Table -->
                    <div id="campaignTable" class="table-responsive" style="display: none;">
                        <table class="table table-bordered">
                            <thead class="table-header">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll" onclick="toggleSelectAllCampaign(this)" />
                                    </th>
                                    <th>S.No</th>
                                    <th>Image</th>
                                    <th>Position</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="campaignTableBody"></tbody>
                        </table>

                        <div class="d-flex justify-content-between table-entries">
                            <span></span>
                        </div>
                    </div>

                    <!-- User Table -->
                    <div id="userTable" class="table-responsive" style="display: none">
                        <div class="search-container">
                            <input type="text" id="userSearchInput" class="search-input" placeholder="Search by mobile number..." onkeyup="searchUsers()">
                            <i class="bi bi-search search-icon"></i>
                        </div>

                        <table class="table table-bordered">
                            <thead class="table-header">
                                <tr>
                                    <th>
                                        <input type="checkbox" id="selectAll-users" onclick="toggleSelectAllUsers(this)" />
                                    </th>
                                    <th>S.No</th>
                                    <th>User Number</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="userTableBody"></tbody>
                        </table>
                        <div class="d-flex justify-content-between user-entries">
                            <span></span>
                        </div>
                    </div>

                    <!-- Add New Campaignn -->
                    <div id="addCampaignForm" class="form-container" style="display: none">
                        <form>
                            <div class="form-group">
                                <label for="campaignName">Campaign Name</label>
                                <input type="text" id="campaignName" placeholder="Enter campaign name" />
                            </div>
                            <div class="form-group" style="display: none">
                                <label for="campaignPosition">Position</label>
                                <input type="number" id="campaignPosition" placeholder="Enter position" />
                            </div>
                            <div class="form-group" style="display: none">
                                <label for="campaignStatus">Status</label>
                                <select id="campaignStatus">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="fileUpload">Upload Photos</label>
                                <div class="file-upload" id="fileUpload">
                                    <input type="file" id="files" name="files" accept="image/png, image/jpeg, image/jpg" multiple />
                                    <p>Upload a File</p>
                                    <p class="subtext">Drag and drop files here</p>
                                    <div id="selectedFiles" style="display: flex; flex-direction: column"></div>
                                    <!-- Container to display file names -->
                                </div>
                            </div>

                            <div class="form-group-allotment  switch-container" style="display: none;">
                                <label for="defaultSwitch">Default</label>
                                <label class="switch">
                                    <input type="checkbox" id="defaultSwitch">
                                    <span class="slider round"></span>
                                </label>
                            </div>
                            <button type="submit" class="submit-btn">Add Campaign</button>
                        </form>
                    </div>

                    <!-- Allot campaign to users -->
                    <div id="allotmentForm" class="form-container" style="display: none">
                        <form id="allotmentFormInner">
                            <div class="form-group-allotment">
                                <label for="inputFieldAllotment">Mobile Numbers</label>
                                <textarea id="inputFieldAllotment" class="form-control-allotment" placeholder="9893xxxxxx"
                                    style="max-width: 100%; width: 100%; min-height: 100px; height: auto; max-height: 70vh; resize: vertical; overflow-y: auto; box-sizing: border-box;"></textarea>
                            </div>
                            <div class="form-group-allotment" style="display: none;">
                                <label for="dropdownAllotment">Campaigns</label>
                                <select id="campaignNameSelect" class="form-control-allotment">
                                </select>
                            </div>
                            <div class="form-group-allotment" style="display: none;">
                                <label for="dropdownAllotment">Operation</label>
                                <select id="operationType" class="form-control-allotment">
                                    <option value="">Select Operation</option>
                                    <option value="add" selected>Add Campaign</option>
                                    <option value="remove">Remove Campaign</option>
                                </select>
                            </div>
                            <div class="form-group-allotment">
                                <button type="submit" class="btn-allotment btn-primary-allotment">Submit</button>
                            </div>
                        </form>
                        <div>

                        </div>
                    </div>

                    <!-- Payments Table -->
                    <div id="paymentsTable" class="table-responsive" style="display: none">
                        <div class="search-container">
                            <input type="text" id="paymentSearchInput" class="search-input" placeholder="Search by mobile, order ID, or transaction ID..." onkeyup="searchPayments()">
                            <i class="bi bi-search search-icon"></i>
                        </div>

                        <div style="margin-bottom: 15px; display: flex; gap: 10px; flex-wrap: wrap;">
                            <select id="statusFilter" class="form-control" style="width: 200px;" onchange="filterPayments()">
                                <option value="">All Statuses</option>
                                <option value="SUCCESS">Success</option>
                                <option value="COMPLETED">Completed</option>
                                <option value="PENDING">Pending</option>
                                <option value="FAILED">Failed</option>
                                <option value="KEY_NOT_CONFIGURED">Not Configured</option>
                            </select>
                            <select id="planFilter" class="form-control" style="width: 200px;" onchange="filterPayments()">
                                <option value="">All Plans</option>
                                <option value="plan_rural_women">Rural Women</option>
                                <option value="plan_students">Students</option>
                                <option value="plan_family">Family</option>
                                <option value="plan_print">Print Papers</option>
                            </select>
                            <button class="btn btn-custom" onclick="exportPayments()">
                                <i class="bi bi-download"></i> Export CSV
                            </button>
                        </div>

                        <table class="table table-bordered">
                            <thead class="table-header">
                                <tr>
                                    <th>Mobile Number</th>
                                    <th>Username</th>
                                    <th>Amount (₹)</th>
                                    <th>Plan</th>
                                    <th style="max-width: 150px;">Order ID</th>
                                    <th style="max-width: 150px;">PhonePe Txn ID</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="paymentsTableBody"></tbody>
                        </table>
                        <div class="d-flex justify-content-between payment-entries">
                            <span id="paymentInfo"></span>
                            <div id="paymentsPagination"></div>
                        </div>
                    </div>


                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
        <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-storage-compat.js"></script>
        <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>

        <script>
            // var selDiv = document.querySelector("#selectedFiles");

            // side nav bar dashboard click event
            document
                .getElementById("dashboardLink")
                .addEventListener("click", function() {
                    document.getElementById("campaignTable").style.display = "block";
                    document.getElementById("userTable").style.display = "none";
                    document.getElementById("addCampaignForm").style.display = "none";
                    document.querySelector(".page-name").textContent = "Dashboard";
                });

            // side nav bar user click event
            document
                .getElementById("usersLink")
                .addEventListener("click", function() {
                    document.getElementById("campaignTable").style.display = "none";
                    document.getElementById("userTable").style.display = "block";
                    document.getElementById("addCampaignForm").style.display = "none";
                    document.getElementById("paymentsTable").style.display = "none";
                    document.querySelector(".page-name").textContent = "Users";
                });

            // side nav bar add campaign links click event
            document
                .getElementById("addCampaignLink")
                .addEventListener("click", function() {
                    document.getElementById("campaignTable").style.display = "none";
                    document.getElementById("userTable").style.display = "none";
                    document.getElementById("addCampaignForm").style.display = "block";
                    document.getElementById("paymentsTable").style.display = "none";
                    document.querySelector(".page-name").textContent = "Add Campaign";
                });

            // side nav bar payments link click event
            document
                .getElementById("paymentsLink")
                .addEventListener("click", function(event) {
                    document.getElementById("campaignTable").style.display = "none";
                    document.getElementById("userTable").style.display = "none";
                    document.getElementById("addCampaignForm").style.display = "none";
                    document.getElementById("paymentsTable").style.display = "block";
                    document.querySelector(".page-name").textContent = "Payments";
                    loadPayments();
                });

            var selDiv = "";

            document.addEventListener("DOMContentLoaded", init, false);

            // Initialization
            function init() {
                document
                    .querySelector("#files")
                    .addEventListener("change", handleFileSelect, false);
                selDiv = document.querySelector("#selectedFiles");
            }

            // File selection filter
            function handleFileSelect(e) {
                if (!e.target.files || !window.FileReader) return;

                selDiv.innerHTML = "";

                var files = e.target.files;
                var i = 0;
                var filesArr = Array.prototype.slice.call(files);
                filesArr.forEach(function(f) {
                    var f = files[i];
                    if (!f.type.match("image.*")) {
                        return;
                    }

                    var reader = new FileReader();
                    reader.onload = function(e) {
                        var html =
                            '<div style="margin-right:auto;"><img src="' +
                            e.target.result +
                            '" style="max-width: 100px; max-height: 100px;">    ' +
                            f.name +
                            "</div><br>";
                        selDiv.innerHTML += html;
                    };
                    reader.readAsDataURL(f);
                    i++;
                });
            }
        </script>

        <script>
            // Firebase configuration (replace with your Firebase project config)
            const firebaseConfig = {
                apiKey: "AIzaSyCqbFW9VUAXKhrLdtqSXhpYFzInCASkrXA",
                authDomain: "onon-4b94c.firebaseapp.com",
                databaseURL: "https://onon-4b94c-default-rtdb.firebaseio.com",
                projectId: "onon-4b94c",
                storageBucket: "onon-4b94c.appspot.com",
                messagingSenderId: "737439084552",
                appId: "1:737439084552:web:3d94bedc3d8526b58d61bd",
                measurementId: "G-QD3GM558ZM",
            };

            // Initialize Firebase
            const app = firebase.initializeApp(firebaseConfig);
            const storage = firebase.storage();
            const firestore = firebase.firestore();
            let usersArray = [];

            // Payment related variables
            let currentPaymentsPage = 1;
            let paymentsPerPage = 20;
            let allPaymentsData = [];

            // ------------------ New campaign creation ------------------
            document
                .querySelector(".submit-btn")
                .addEventListener("click", async (e) => {
                    e.preventDefault();

                    document.getElementById("spinner-overlay").style.display = "flex";

                    const filesInput = document.getElementById("files");
                    const files = filesInput.files;

                    if (!files.length) {
                        document.getElementById("spinner-overlay").style.display = "none";
                        alert("No files selected.");
                        return;
                    }

                    const campaignName = document.getElementById("campaignName").value;
                    const campaignPosition =
                        document.getElementById("campaignPosition").value;
                    const campaignStatus =
                        document.getElementById("campaignStatus").value;

                    if (!campaignName) {
                        document.getElementById("spinner-overlay").style.display = "none";
                        alert("Please fill all the fields.");
                        return;
                    }

                    // try {
                    //     await storeFilesInStorage(campaignName, files);
                    // } catch (error) {
                    //     console.error("Error:", error);
                    // } finally {
                    //     // Hide the spinner after operations are complete
                    //     document.getElementById("spinner-overlay").style.display = "none";
                    //     document.location.reload();
                    // }


                    try {
                        await saveCampaign(campaignName, files);
                    } catch (error) {
                        console.error("Error:", error);
                    } finally {
                        // Hide the spinner after operations are complete
                        document.getElementById("spinner-overlay").style.display = "none";
                        document.location.reload();
                    }
                });

            // function to call fetch api and send files and campaign name to api endpoint
            async function saveCampaign(campaignName, files) {
                const formData = new FormData();
                formData.append("campaign_name", campaignName);

                for (let i = 0; i < files.length; i++) {
                    formData.append("campaign_images[]", files[i]);
                }

                const response = await fetch("<?php echo base_url('admin/api/add-campaign'); ?>", {
                    method: "POST",
                    body: formData,
                });

                if (!response.ok) {
                    throw new Error("Network response was not ok");
                }

                const result = await response.json();
                console.log("Success:", result);
                if (result.status === 'success') {
                    alert("Campaign added successfully.");
                    document.location.reload();
                } else {
                    alert("Error adding campaign: " + result.message);
                }
            }

            async function displayCampaigns() {
                try {
                    document.getElementById("spinner-overlay").style.display = "flex";

                    // Fetch campaigns from API
                    const response = await fetch("<?php echo base_url('admin/api/get-campaigns'); ?>", {
                        method: "GET",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to fetch campaigns");
                    }

                    const result = await response.json();

                    if (result.status === 'error') {
                        console.error("Error fetching campaigns:", result.message);
                        alert(result.message);
                        return;
                    }

                    const campaigns = result.campaigns;
                    console.log("Campaigns:", campaigns);

                    const container = document.getElementById("campaignContainer");
                    container.innerHTML = ""; // Clear existing content

                    if (!campaigns || campaigns.length === 0) {
                        container.innerHTML = '<tr><td colspan="5" class="text-center">No campaigns found.</td></tr>';
                        return;
                    }

                    campaigns.forEach((campaign, index) => {
                        const row = document.createElement("tr");
                        row.setAttribute("data-campaign-id", campaign.campaign_id);
                        row.style.cursor = "pointer";

                        let thumbnailHtml = '<span class="text-muted">No Image</span>';
                        if (campaign.campaign_thumbnail) {
                            thumbnailHtml = `<img src="<?php echo base_url(); ?>${campaign.campaign_thumbnail}" 
                                     alt="${campaign.campaign_name}" 
                                     style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">`;
                        }

                        row.innerHTML = `
                            <td>
                                <input type="checkbox" class="campaign-row-checkbox" onclick="updateCampaignSelectedCount(event)" id="campaign_${campaign.campaign_id}">
                            </td>
                            <td>${index + 1}</td>
                            <td>${thumbnailHtml}</td>
                            <td class="campaign-name-cell">${campaign.campaign_name}</td>
                            <td>
                                <button class="btn btn-sm btn-primary action-btn" onclick="viewCampaign(event, '${campaign.campaign_id}')">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-danger action-btn" onclick="deleteCampaign(event, '${campaign.campaign_id}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        `;

                        // Add click event for entire row (except checkbox and buttons)
                        row.addEventListener('click', function(e) {
                            if (e.target.type !== 'checkbox' && !e.target.closest('button')) {
                                const encodedId = encodeURIComponent(campaign.campaign_id);
                                window.location.href = `?page=showcampaign&campaign=${encodedId}`;
                            }
                        });

                        container.appendChild(row);
                    });
                } catch (error) {
                    console.error("Error:", error);
                    alert("Failed to load campaigns. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            function toggleSelectAllCampaigns(checkbox) {
                const checkboxes = document.querySelectorAll(".campaign-row-checkbox");
                checkboxes.forEach((cb) => (cb.checked = checkbox.checked));
                updateCampaignSelectedCount();
            }

            function updateCampaignSelectedCount(event) {
                if (event) {
                    event.stopPropagation();
                }
                const selectedCount = document.querySelectorAll(".campaign-row-checkbox:checked").length;
                document.getElementById("selectedCount").innerText = selectedCount;
                if (selectedCount > 0) {
                    document.getElementById("selectedCountDiv").style.display = "flex";
                } else {
                    document.getElementById("selectedCountDiv").style.display = "none";
                }
            }

            function viewCampaign(event, campaignId) {
                event.stopPropagation();
                const encodedId = encodeURIComponent(campaignId);
                window.location.href = `?page=showcampaign&campaign=${encodedId}`;
            }

            async function deleteCampaign(event, campaignId) {
                event.stopPropagation();
                if (!confirm("Are you sure you want to delete this campaign?")) {
                    return;
                }

                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    const response = await fetch(`<?php echo base_url('admin/api/delete-campaign/'); ?>${campaignId}`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to delete campaign");
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        alert("Campaign deleted successfully!");
                        displayCampaigns();
                    } else {
                        alert("Error: " + result.message);
                    }

                } catch (error) {
                    console.error("Error deleting campaign:", error);
                    alert("Failed to delete campaign. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // ------------------ Fetch and display campaigns ------------------
            async function fetchCampaigns(campaignId) {
                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    // Fetch campaign images from API
                    const response = await fetch(`<?php echo base_url('admin/api/get-campaign-images/'); ?>${campaignId}`, {
                        method: "GET",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to fetch campaign images");
                    }

                    const result = await response.json();

                    if (result.status === 'error') {
                        console.error("Error fetching campaign images:", result.message);
                        alert(result.message);
                        return;
                    }

                    const images = result.images;
                    console.log("Campaign Images:", images);

                    const tableBody = document.getElementById("campaignTableBody");
                    const entryInfo = document.querySelector(
                        ".d-flex.justify-content-between.table-entries span"
                    );

                    // Clear existing table rows
                    tableBody.innerHTML = "";

                    if (!images || images.length === 0) {
                        const noDataRow = document.createElement("tr");
                        noDataRow.innerHTML = `<td colspan="6" class="text-center">No images found for this campaign.</td>`;
                        tableBody.appendChild(noDataRow);
                        entryInfo.textContent = "Showing 0 entries";
                        return;
                    }

                    images.forEach((image, index) => {
                        const row = document.createElement("tr");
                        row.setAttribute("data-id", image.image_id);
                        row.setAttribute("data-campaign-id", campaignId);

                        const status = image.status || 'ACTIVE';
                        const isActive = status.toUpperCase() === 'ACTIVE';
                        const badgeClass = isActive ? 'bg-success' : 'bg-secondary';
                        const buttonClass = isActive ? 'btn-secondary' : 'btn-success';
                        const buttonIcon = isActive ? 'bi-x-circle' : 'bi-check-circle';

                        row.innerHTML = `
                            <td>
                                <input type="checkbox" class="row-checkbox" onclick="updateSelectedCount()" id="img_${image.image_id}">
                            </td>
                            <td>${index + 1}</td>
                            <td>
                                <img src="<?php echo base_url(); ?>${image.image_path}" 
                                     alt="Campaign Image" 
                                     style="max-width: 200px; max-height: 200px; object-fit: contain;">
                            </td>
                            <td>${image.position || index + 1}</td>
                            <td>
                                <span class="badge ${badgeClass}">${status.toUpperCase()}</span>
                            </td>
                            <td>
                                <button class="btn btn-sm ${buttonClass} action-btn" onclick="toggleImageStatus('${image.image_id}', '${status.toUpperCase()}', '${campaignId}')">
                                    <i class="bi ${buttonIcon}"></i>
                                </button>
                                <button class="btn btn-sm btn-danger action-btn" onclick="deleteImage('${image.image_id}', '${campaignId}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        `;

                        tableBody.appendChild(row);
                    });

                    // Update entry info
                    entryInfo.textContent = `Showing 1 to ${images.length} of ${images.length} entries`;

                } catch (error) {
                    console.error("Error:", error);
                    alert("Failed to load campaign images. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // Function to delete a campaign image
            async function deleteImage(imageId, campaignId) {
                if (!confirm("Are you sure you want to delete this image?")) {
                    return;
                }

                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    const response = await fetch(`<?php echo base_url('admin/api/delete-campaign-image/'); ?>${imageId}`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to delete image");
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        alert("Image deleted successfully!");
                        // Reload the campaign images
                        fetchCampaigns(campaignId);
                    } else {
                        alert("Error: " + result.message);
                    }

                } catch (error) {
                    console.error("Error deleting image:", error);
                    alert("Failed to delete image. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // Function to toggle image status
            async function toggleImageStatus(imageId, currentStatus, campaignId) {
                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    const newStatus = currentStatus === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';

                    const response = await fetch("<?php echo base_url('admin/api/update-campaign-status'); ?>", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: `image_id=${imageId}&status=${newStatus}`
                    });

                    if (!response.ok) {
                        throw new Error("Failed to update status");
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        alert("Status updated successfully!");
                        // Reload the campaign images
                        fetchCampaigns(campaignId);
                    } else {
                        alert("Error: " + result.message);
                    }

                } catch (error) {
                    console.error("Error updating status:", error);
                    alert("Failed to update status. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            async function getUsers() {
                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    // Fetch users from API
                    const response = await fetch("<?php echo base_url('admin/api/get-users'); ?>", {
                        method: "GET",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to fetch users");
                    }

                    const result = await response.json();

                    if (result.status === 'error') {
                        console.error("Error fetching users:", result.message);
                        alert(result.message);
                        return;
                    }

                    const users = result.users;
                    console.log("Users:", users);

                    const userTableBody = document.getElementById("userTableBody");
                    const userTable = document.getElementById("userTable");
                    const entryInfo = document.querySelector(
                        ".d-flex.justify-content-between.user-entries span"
                    );

                    // Clear existing table rows
                    userTableBody.innerHTML = "";

                    if (!users || users.length === 0) {
                        userTable.style.display = "none";
                        entryInfo.style.display = "none";
                        const noDataRow = document.createElement("tr");
                        noDataRow.innerHTML = `<td colspan="5" class="text-center">No users found.</td>`;
                        userTableBody.appendChild(noDataRow);
                        return;
                    }

                    userTable.style.display = "block";

                    users.forEach((user, index) => {
                        const row = document.createElement("tr");
                        row.setAttribute("data-id", user.user_id);
                        row.setAttribute("data-mobile", user.mobile_number);

                        const status = user.status || 'ACTIVE';
                        const isActive = status.toUpperCase() === 'ACTIVE';
                        const badgeClass = isActive ? 'bg-success' : 'bg-secondary';
                        const buttonClass = isActive ? 'btn-secondary' : 'btn-success';
                        const buttonIcon = isActive ? 'bi-x-circle' : 'bi-check-circle';

                        row.innerHTML = `
                            <td>
                                <input type="checkbox" class="user-row-checkbox" onclick="updateUserSelectedCount()" id="user_${user.user_id}">
                            </td>
                            <td>${index + 1}</td>
                            <td>${user.mobile_number || "N/A"}</td>
                            <td>
                                <span class="badge ${badgeClass}">${status.toUpperCase()}</span>
                            </td>
                            <td>
                                <button class="btn btn-sm ${buttonClass} action-btn" onclick="toggleUserStatus('${user.user_id}', '${status.toUpperCase()}')">
                                    <i class="bi ${buttonIcon}"></i>
                                </button>
                                <button class="btn btn-sm btn-primary action-btn" onclick="generateUserLink('${user.mobile_number}')">
                                    <i class="bi bi-link-45deg"></i>
                                </button>
                                <button class="btn btn-sm btn-danger action-btn" onclick="deleteUser('${user.user_id}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        `;

                        userTableBody.appendChild(row);
                        usersArray.push(user.mobile_number);
                    });

                    // Update entry info
                    entryInfo.textContent = `Showing 1 to ${users.length} of ${users.length} entries`;

                } catch (error) {
                    console.error("Error:", error);
                    alert("Failed to load users. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // Function to toggle user status
            async function toggleUserStatus(userId, currentStatus) {
                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    const newStatus = currentStatus === 'ACTIVE' ? 'INACTIVE' : 'ACTIVE';

                    const response = await fetch("<?php echo base_url('admin/api/toggle-user-status'); ?>", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: `user_id=${userId}&status=${newStatus}`
                    });

                    if (!response.ok) {
                        throw new Error("Failed to update user status");
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        alert("User status updated successfully!");
                        // Reload users list
                        getUsers();
                    } else {
                        alert("Error: " + result.message);
                    }

                } catch (error) {
                    console.error("Error updating user status:", error);
                    alert("Failed to update user status. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // Function to delete a user
            async function deleteUser(userId) {
                if (!confirm("Are you sure you want to delete this user?")) {
                    return;
                }

                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    const response = await fetch(`<?php echo base_url('admin/api/delete-user/'); ?>${userId}`, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to delete user");
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        alert("User deleted successfully!");
                        // Reload users list
                        getUsers();
                    } else {
                        alert("Error: " + result.message);
                    }

                } catch (error) {
                    console.error("Error deleting user:", error);
                    alert("Failed to delete user. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // Select all sidebar links
            const sidebarLinks = document.querySelectorAll(".sidebar a");

            function toggleSelectAllCampaign(checkbox) {
                const checkboxes = document.querySelectorAll(".row-checkbox");
                checkboxes.forEach((cb) => (cb.checked = checkbox.checked));
                updateSelectedCount();
            }

            function updateSelectedCount() {
                const selectedCount = document.querySelectorAll(
                    ".row-checkbox:checked"
                ).length;
                document.getElementById("selectedCount").innerText = selectedCount;
                if (selectedCount > 0) {
                    document.getElementById("selectedCountDiv").style.display = "flex";
                } else {
                    document.getElementById("selectedCountDiv").style.display = "none";
                }
            }

            function toggleSelectAllUsers(checkbox) {
                const checkboxes = document.querySelectorAll(".user-row-checkbox");
                checkboxes.forEach((cb) => (cb.checked = checkbox.checked));
                updateUserSelectedCount();
            }

            function updateUserSelectedCount() {
                const selectedCount = document.querySelectorAll(
                    ".user-row-checkbox:checked"
                ).length;
                document.getElementById("selectedUserCount").innerText = selectedCount;
                if (selectedCount > 0) {
                    document.getElementById("selectedUserCountDiv").style.display = "flex";
                } else {
                    document.getElementById("selectedUserCountDiv").style.display = "none";
                }
            }

            function searchUsers() {
                const input = document.getElementById("userSearchInput");
                const filter = input.value.toLowerCase().trim();
                const table = document.getElementById("userTableBody");
                const rows = table.getElementsByTagName("tr");

                let visibleCount = 0;

                for (let i = 0; i < rows.length; i++) {
                    const mobileCell = rows[i].getElementsByTagName("td")[2]; // Mobile number is in the 3rd column (index 2)

                    if (mobileCell) {
                        const mobileNumber = mobileCell.textContent || mobileCell.innerText;

                        if (mobileNumber.toLowerCase().indexOf(filter) > -1) {
                            rows[i].style.display = "";
                            visibleCount++;
                        } else {
                            rows[i].style.display = "none";
                        }
                    }
                }

                // Update entry info
                const entryInfo = document.querySelector(".d-flex.justify-content-between.user-entries span");
                if (entryInfo) {
                    if (visibleCount === 0 && filter !== "") {
                        entryInfo.textContent = "No matching users found";
                    } else {
                        entryInfo.textContent = `Showing ${visibleCount} of ${rows.length} entries`;
                    }
                }
            }

            function getUserSelectedRows() {
                const selectedRows = [];
                document
                    .querySelectorAll(".user-row-checkbox:checked")
                    .forEach((checkbox) => {
                        const row = checkbox.closest("tr");
                        const documentId = row.getAttribute("data-id"); // Use a `data-id` attribute for the document ID
                        const campaignName = row.getAttribute("data-name"); // Use a `data-id` attribute for the document ID
                        // selectedRows.push(documentId);
                        const selectedRow = {
                            documentId: documentId,
                            campaignName: campaignName,
                        };

                        // Push the object into the selectedRows array
                        selectedRows.push(selectedRow);
                    });
                console.log(selectedRows);
                return selectedRows;
            }

            function getCampaignSelectedRows() {
                const selectedRows = [];
                document
                    .querySelectorAll(".campaign-row-checkbox:checked")
                    .forEach((checkbox) => {
                        const row = checkbox.closest("tr");
                        const campaignId = row.getAttribute("data-campaign-id");
                        selectedRows.push(campaignId);
                    });
                console.log(selectedRows);
                return selectedRows;
            }

            async function deleteSelectedRows() {
                const selectedRows = getCampaignSelectedRows();
                console.log(selectedRows);
                if (selectedRows.length === 0) {
                    alert("No campaigns selected.");
                    return;
                }

                if (!confirm(`Are you sure you want to delete ${selectedRows.length} selected campaign(s)?`)) {
                    return;
                }

                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    let successCount = 0;
                    let failCount = 0;

                    for (const campaignId of selectedRows) {
                        try {
                            const response = await fetch(`<?php echo base_url('admin/api/delete-campaign/'); ?>${campaignId}`, {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json"
                                }
                            });

                            if (!response.ok) {
                                throw new Error("Failed to delete campaign");
                            }

                            const result = await response.json();

                            if (result.status === 'success') {
                                successCount++;
                            } else {
                                failCount++;
                                console.error(`Failed to delete campaign ${campaignId}:`, result.message);
                            }
                        } catch (error) {
                            failCount++;
                            console.error(`Error deleting campaign ${campaignId}:`, error);
                        }
                    }

                    if (failCount === 0) {
                        alert(`Successfully deleted ${successCount} campaign(s)!`);
                    } else {
                        alert(`Deleted ${successCount} campaign(s). Failed to delete ${failCount} campaign(s).`);
                    }

                    displayCampaigns();

                } catch (error) {
                    console.error("Error deleting campaigns:", error);
                    alert("Failed to delete campaigns. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            async function deleteUserSelectedRows() {
                const selectedRows = getUserSelectedRows(); // Retrieve selected row document IDs
                console.log(selectedRows);
                if (selectedRows.length === 0) {
                    alert("No rows selected.");
                    return;
                }

                if (!confirm("Are you sure you want to delete the selected users?")) {
                    return;
                }

                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    let successCount = 0;
                    let failCount = 0;

                    // Delete each user via API
                    for (const row of selectedRows) {
                        try {
                            const response = await fetch(`<?php echo base_url('admin/api/delete-user/'); ?>${row.documentId}`, {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json"
                                }
                            });

                            if (!response.ok) {
                                throw new Error("Failed to delete user");
                            }

                            const result = await response.json();

                            if (result.status === 'success') {
                                successCount++;
                            } else {
                                failCount++;
                                console.error(`Failed to delete user ${row.documentId}:`, result.message);
                            }
                        } catch (error) {
                            failCount++;
                            console.error(`Error deleting user ${row.documentId}:`, error);
                        }
                    }

                    // Show result message
                    if (failCount === 0) {
                        alert(`Successfully deleted ${successCount} user(s)!`);
                    } else {
                        alert(`Deleted ${successCount} user(s). Failed to delete ${failCount} user(s).`);
                    }

                    // Reload users list
                    getUsers();

                } catch (error) {
                    console.error("Error deleting users:", error);
                    alert("Failed to delete users. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }
        </script>
        <script>
            // Get the query string part of the URL
            const queryString = window.location.search;

            // Create a URLSearchParams object
            const urlParams = new URLSearchParams(queryString);

            // Get the value of the 'page' parameter
            const pageValue = urlParams.get('page');

            if (pageValue == null || pageValue.trim() == "") {
                document.getElementById("campaign-selector").style.display = "block";
                document.getElementById("campaignTable").style.display = "none";
                document.getElementById("userTable").style.display = "none";
                document.getElementById("allotmentForm").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "none";
                document.querySelector(".page-name").textContent = "Dashboard";
                document.getElementById("dashboardLink").className = "active";
                // Fetch and display campaigns
                displayCampaigns();

            } else if (pageValue == "showcampaign") {
                const campaign = urlParams.get('campaign');
                document.getElementById("campaignTable").style.display = "block";
                document.getElementById("userTable").style.display = "none";
                document.getElementById("allotmentForm").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "none";
                document.querySelector(".page-name").textContent = "Dashboard";
                document.getElementById("dashboardLink").className = "active";
                // Fetch and display campaigns
                fetchCampaigns(campaign);

            } else if (pageValue == "users") {
                document.getElementById("campaignTable").style.display = "none";
                document.getElementById("userTable").style.display = "block";
                document.getElementById("allotmentForm").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "none";
                document.querySelector(".page-name").textContent = "Users";
                document.getElementById("usersLink").className = "active";
                // Fetch and display users
                getUsers();
            } else if (pageValue == "add-campaign") {
                console.log("here");
                document.getElementById("campaignTable").style.display = "none";
                document.getElementById("userTable").style.display = "none";
                document.getElementById("allotmentForm").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "block";
                document.getElementById("addCampaignLink").className = "active";
                document.querySelector(".page-name").textContent = "Add New Campaign";
            } else if (pageValue == "allot-campaign") {
                console.log("here1");
                document.getElementById("campaignTable").style.display = "none";
                document.getElementById("userTable").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "none";
                document.getElementById("allotmentForm").style.display = "block";
                document.getElementById("allotCampaign").className = "active";
                document.querySelector(".page-name").textContent = "Allot Campaigns";
                updateUserNumbers();
                document.getElementById("inputFieldAllotment").value = usersArray.join("\n");
            } else if (pageValue == "payments") {
                document.getElementById("campaign-selector").style.display = "none";
                document.getElementById("campaignTable").style.display = "none";
                document.getElementById("userTable").style.display = "none";
                document.getElementById("allotmentForm").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "none";
                document.getElementById("paymentsTable").style.display = "block";
                document.getElementById("paymentsLink").className = "active";
                document.querySelector(".page-name").textContent = "Payments";
                // Fetch and display payments
                loadPayments();
            } else {
                document.getElementById("campaign-selector").style.display = "block";
                document.getElementById("campaignTable").style.display = "none";
                document.getElementById("userTable").style.display = "none";
                document.getElementById("allotmentForm").style.display = "none";
                document.getElementById("addCampaignForm").style.display = "none";
                document.querySelector(".page-name").textContent = "Dashboard";
                document.getElementById("dashboardLink").className = "active";
                // Fetch and display campaigns
                displayCampaigns();
            }

            document.getElementById('allotmentFormInner').addEventListener('submit', function(event) {
                // Prevent the default form submission
                event.preventDefault();

                // Get the form values
                const mobileNumbers = document.getElementById('inputFieldAllotment').value.trim();
                const mobileNumbersArray = mobileNumbers ? mobileNumbers.split('\n').map(num => num.trim()).filter(num => num !== '') : [];

                if (mobileNumbersArray.length === 0) {
                    alert('Please enter mobile numbers');
                    return;
                }

                // Add new users
                addNewUsers(mobileNumbersArray);

                // You can now use these values to perform further actions, such as sending them to a server
            });

            // Function to add new users via API
            async function addNewUsers(mobileNumbersArray) {
                if (!mobileNumbersArray || mobileNumbersArray.length === 0) {
                    alert('No mobile numbers to add');
                    return;
                }

                document.getElementById("spinner-overlay").style.display = "flex";

                try {
                    const response = await fetch("<?php echo base_url('admin/api/add-users'); ?>", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: `mobile_numbers=${encodeURIComponent(JSON.stringify(mobileNumbersArray))}`
                    });

                    if (!response.ok) {
                        throw new Error("Failed to add users");
                    }

                    const result = await response.json();

                    if (result.status === 'success') {
                        const summary = result.summary;
                        let message = `User Addition Complete:\n\n`;
                        message += `Total Submitted: ${summary.total_submitted}\n`;
                        message += `Successfully Added: ${summary.added}\n`;
                        message += `Already Exists: ${summary.already_exists}\n`;
                        message += `Invalid Numbers: ${summary.invalid}\n`;

                        alert(message);

                        // Reload the page to refresh user list
                        window.location.reload();
                    } else {
                        alert("Error: " + result.message);
                    }

                } catch (error) {
                    console.error("Error adding users:", error);
                    alert("Failed to add users. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            // Auto-resize textarea based on content
            function autoResizeTextarea(textarea) {
                textarea.style.height = 'auto';
                textarea.style.height = Math.min(textarea.scrollHeight, window.innerHeight * 0.7) + 'px';
            }

            // Add event listener to textarea for auto-resize
            document.addEventListener('DOMContentLoaded', function() {
                const textarea = document.getElementById('inputFieldAllotment');
                if (textarea) {
                    textarea.addEventListener('input', function() {
                        autoResizeTextarea(this);
                    });
                }
            });

            async function updateUserNumbers() {
                try {
                    // Clear existing usersArray
                    usersArray = [];

                    // Fetch users from API
                    const response = await fetch("<?php echo base_url('admin/api/get-users'); ?>", {
                        method: "GET",
                        headers: {
                            "Content-Type": "application/json"
                        }
                    });

                    if (!response.ok) {
                        throw new Error("Failed to fetch users");
                    }

                    const result = await response.json();

                    if (result.status === 'error') {
                        console.error("Error fetching users:", result.message);
                        return;
                    }

                    const users = result.users;

                    if (users && users.length > 0) {
                        users.forEach((user) => {
                            if (user.mobile_number) {
                                usersArray.push(user.mobile_number);
                            }
                        });

                        if (usersArray.length > 0) {
                            const textarea = document.getElementById("inputFieldAllotment");
                            textarea.value = usersArray.join("\n");
                            // Auto-resize after setting value
                            autoResizeTextarea(textarea);
                        }
                    }

                } catch (error) {
                    console.error("Error updating user numbers:", error);
                }
            }

            async function generateUserLink(mobileNumber) {
                try {
                    document.getElementById("spinner-overlay").style.display = "flex";

                    // Generate a unique token
                    const token = generateUniqueToken();
                    const expiresAt = firebase.firestore.Timestamp.fromDate(new Date(Date.now() + 24 * 60 * 60 * 1000)); // 24 hours expiry

                    // Store token in Firestore
                    await firestore.collection('auth-tokens').add({
                        token: token,
                        mobileNumber: mobileNumber,
                        used: false,
                        createdAt: firebase.firestore.FieldValue.serverTimestamp(),
                        expiresAt: expiresAt
                    });

                    // Generate the link with new format: base_url/user-authorised
                    // const baseUrl = window.location.origin + window.location.pathname.replace('admin', '');
                    const baseUrl = "<?php echo base_url(); ?>";
                    const userLink = `${baseUrl}user-authorised?mobile=${mobileNumber}&token=${token}`;

                    // Show modal with link
                    showLinkModal(mobileNumber, userLink);

                } catch (error) {
                    console.error("Error generating link:", error);
                    alert("Failed to generate link. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
            }

            function showLinkModal(mobileNumber, link) {
                // Set mobile number
                document.getElementById('modalMobileNumber').textContent = mobileNumber;

                // Set generated time
                const now = new Date();
                const timeString = now.toLocaleString('en-US', {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                document.getElementById('modalGeneratedTime').textContent = timeString;

                // Set link
                document.getElementById('generatedLink').value = link;

                // Reset copy button
                const copyBtn = document.getElementById('copyLinkBtn');
                copyBtn.innerHTML = '<i class="bi bi-clipboard"></i> Copy';
                copyBtn.classList.remove('copied');

                // Show modal
                document.getElementById('linkModalOverlay').style.display = 'flex';
            }

            function closeLinkModal() {
                document.getElementById('linkModalOverlay').style.display = 'none';
            }

            function sendViaWhatsApp() {
                const linkInput = document.getElementById('generatedLink');
                const mobileNumber = document.getElementById('modalMobileNumber').textContent;
                const link = linkInput.value;

                // Create WhatsApp message
                const message = `Hello! Here is your access link for Jeevan Ka Jal:\n\n${link}\n\nThis link is valid for 24 hours and can only be used once.`;

                // Encode the message for URL
                const encodedMessage = encodeURIComponent(message);

                // Create WhatsApp URL with the user's mobile number
                const whatsappUrl = `https://wa.me/${mobileNumber}?text=${encodedMessage}`;

                // Open WhatsApp in a new window/tab
                window.open(whatsappUrl, '_blank');
            }

            function copyLinkToClipboard() {
                const linkInput = document.getElementById('generatedLink');
                const copyBtn = document.getElementById('copyLinkBtn');

                // Select and copy
                linkInput.select();
                linkInput.setSelectionRange(0, 99999); // For mobile devices

                navigator.clipboard.writeText(linkInput.value).then(() => {
                    // Update button to show success
                    copyBtn.innerHTML = '<i class="bi bi-check-lg"></i> Copied!';
                    copyBtn.classList.add('copied');

                    // Reset button after 2 seconds
                    setTimeout(() => {
                        copyBtn.innerHTML = '<i class="bi bi-clipboard"></i> Copy';
                        copyBtn.classList.remove('copied');
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy:', err);
                    alert('Failed to copy link. Please copy manually.');
                });
            }

            // Close modal when clicking outside
            document.addEventListener('click', function(event) {
                const modal = document.getElementById('linkModalOverlay');
                if (event.target === modal) {
                    closeLinkModal();
                }
            });

            function generateUniqueToken() {
                // Generate a random token using crypto API or fallback
                const array = new Uint8Array(32);
                if (window.crypto && window.crypto.getRandomValues) {
                    window.crypto.getRandomValues(array);
                } else {
                    for (let i = 0; i < array.length; i++) {
                        array[i] = Math.floor(Math.random() * 256);
                    }
                }
                return Array.from(array, byte => byte.toString(16).padStart(2, '0')).join('');
            }

            // Payment related functions
            async function loadPayments(page = 1) {
                try {
                    currentPaymentsPage = page;
                    const searchQuery = document.getElementById('paymentSearchInput').value;
                    const statusFilter = document.getElementById('statusFilter').value;
                    const planFilter = document.getElementById('planFilter').value;

                    const response = await fetch('<?php echo base_url("api/get-payments"); ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            page: page,
                            limit: paymentsPerPage,
                            search: searchQuery,
                            status: statusFilter,
                            plan: planFilter
                        })
                    });

                    const data = await response.json();

                    if (data.status === 'success') {
                        allPaymentsData = data.payments;
                        displayPayments(data.payments);
                        updatePaymentsPagination(data.totalPages, page);
                    } else {
                        console.error('Error loading payments:', data.message);
                        alert('Failed to load payments: ' + data.message);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    // alert('Failed to load payments. Please try again.');
                }
            }

            function displayPayments(payments) {
                const tbody = document.getElementById('paymentsTableBody');
                tbody.innerHTML = '';

                if (!payments || payments.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4">No payments found</td></tr>';
                    return;
                }

                payments.forEach(payment => {
                    const row = document.createElement('tr');

                    // Format status badge
                    let statusBadge = '';
                    if (payment.status === 'SUCCESS' || payment.status === 'COMPLETED') {
                        statusBadge = '<span class="badge bg-success">Success</span>';
                    } else if (payment.status === 'PENDING') {
                        statusBadge = '<span class="badge bg-warning text-dark">Pending</span>';
                    } else if (payment.status === 'FAILED') {
                        statusBadge = '<span class="badge bg-danger">Failed</span>';
                    } else if (payment.status === 'KEY_NOT_CONFIGURED') {
                        statusBadge = '<span class="badge bg-secondary">Not Configured</span>';
                    } else {
                        statusBadge = `<span class="badge bg-info">${payment.status || 'Unknown'}</span>`;
                    }

                    // Format plan name
                    const planNames = {
                        'plan_rural_women': 'Rural Women',
                        'plan_students': 'Students',
                        'plan_family': 'Family',
                        'plan_print': 'Print Papers'
                    };
                    const planName = planNames[payment.plan_id] || payment.plan_id || 'N/A';

                    // Format created date
                    const createdDate = new Date(payment.created_at).toLocaleString('en-IN');

                    row.innerHTML = `
                        <td>${payment.user_number || 'N/A'}</td>
                        <td>${payment.username || 'N/A'}</td>
                        <td>₹${(parseFloat(payment.amount) / 100).toFixed(2)}</td>
                        <td>${planName}</td>
                        <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${payment.merchant_order_id || 'N/A'}">${payment.merchant_order_id || 'N/A'}</td>
                        <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${payment.phonepe_txn_id || 'N/A'}">${payment.phonepe_txn_id || 'N/A'}</td>
                        <td>${statusBadge}</td>
                        <td>${createdDate}</td>
                        <td>
                            <button class="btn btn-sm btn-info" onclick="viewPaymentDetails('${payment.id}')">
                                <i class="bi bi-eye"></i> View
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }

            function updatePaymentsPagination(totalPages, currentPage) {
                const paginationDiv = document.getElementById('paymentsPagination');
                paginationDiv.innerHTML = '';

                if (totalPages <= 1) return;

                const nav = document.createElement('nav');
                const ul = document.createElement('ul');
                ul.className = 'pagination justify-content-center';

                // Previous button
                const prevLi = document.createElement('li');
                prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
                prevLi.innerHTML = `<a class="page-link" href="#" onclick="loadPayments(${currentPage - 1}); return false;">Previous</a>`;
                ul.appendChild(prevLi);

                // Page numbers
                for (let i = 1; i <= totalPages; i++) {
                    if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                        const li = document.createElement('li');
                        li.className = `page-item ${i === currentPage ? 'active' : ''}`;
                        li.innerHTML = `<a class="page-link" href="#" onclick="loadPayments(${i}); return false;">${i}</a>`;
                        ul.appendChild(li);
                    } else if (i === currentPage - 3 || i === currentPage + 3) {
                        const li = document.createElement('li');
                        li.className = 'page-item disabled';
                        li.innerHTML = '<a class="page-link" href="#">...</a>';
                        ul.appendChild(li);
                    }
                }

                // Next button
                const nextLi = document.createElement('li');
                nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
                nextLi.innerHTML = `<a class="page-link" href="#" onclick="loadPayments(${currentPage + 1}); return false;">Next</a>`;
                ul.appendChild(nextLi);

                nav.appendChild(ul);
                paginationDiv.appendChild(nav);
            }

            function searchPayments() {
                loadPayments(1);
            }

            function filterPayments() {
                loadPayments(1);
            }

            function exportPayments() {
                if (!allPaymentsData || allPaymentsData.length === 0) {
                    alert('No data to export');
                    return;
                }

                const planNames = {
                    'plan_rural_women': 'Rural Women',
                    'plan_students': 'Students',
                    'plan_family': 'Family',
                    'plan_print': 'Print Papers'
                };

                // Create CSV content
                let csv = 'Order ID,PhonePe Transaction ID,Mobile Number,Username,Amount,Plan,Status,Created At\n';

                allPaymentsData.forEach(payment => {
                    const planName = planNames[payment.plan_id] || 'N/A';
                    const createdDate = new Date(payment.created_at).toLocaleString('en-IN');

                    csv += `"${payment.merchant_order_id || 'N/A'}",`;
                    csv += `"${payment.phonepe_txn_id || 'N/A'}",`;
                    csv += `"${payment.user_number || 'N/A'}",`;
                    csv += `"${payment.username || 'N/A'}",`;
                    csv += `"₹${(parseFloat(payment.amount) / 100).toFixed(2)}",`;
                    csv += `"${planName}",`;
                    csv += `"${payment.status}",`;
                    csv += `"${createdDate}"\n`;
                });

                // Create and download file
                const blob = new Blob([csv], {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);

                link.setAttribute('href', url);
                link.setAttribute('download', `payments_export_${new Date().getTime()}.csv`);
                link.style.visibility = 'hidden';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            function viewPaymentDetails(paymentId) {
                // Find payment in current data
                const payment = allPaymentsData.find(p => p.id == paymentId);
                if (!payment) {
                    alert('Payment details not found');
                    return;
                }

                // Create modal HTML
                const modalHtml = `
                    <div class="modal fade" id="paymentDetailModal" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Payment Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <strong>Order ID:</strong> ${payment.merchant_order_id || 'N/A'}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>PhonePe Transaction ID:</strong> ${payment.phonepe_txn_id || 'N/A'}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Mobile Number:</strong> ${payment.user_number || 'N/A'}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Username:</strong> ${payment.username || 'N/A'}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Amount:</strong> ₹${(parseFloat(payment.amount) / 100).toFixed(2)}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Status:</strong> ${payment.status}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Created At:</strong> ${new Date(payment.created_at).toLocaleString('en-IN')}
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <strong>Updated At:</strong> ${new Date(payment.updated_at).toLocaleString('en-IN')}
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <strong>Request Payload:</strong>
                                        <pre class="bg-light p-3 rounded mt-2" style="max-height: 200px; overflow-y: auto;">${payment.payload || 'N/A'}</pre>
                                    </div>
                                    <div class="mt-3">
                                        <strong>Response:</strong>
                                        <pre class="bg-light p-3 rounded mt-2" style="max-height: 200px; overflow-y: auto;">${payment.response || 'N/A'}</pre>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                // Remove existing modal if any
                const existingModal = document.getElementById('paymentDetailModal');
                if (existingModal) {
                    existingModal.remove();
                }

                // Add modal to body
                document.body.insertAdjacentHTML('beforeend', modalHtml);

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('paymentDetailModal'));
                modal.show();

                // Remove modal from DOM after it's hidden
                document.getElementById('paymentDetailModal').addEventListener('hidden.bs.modal', function() {
                    this.remove();
                });
            }
        </script>
</body>

</html>