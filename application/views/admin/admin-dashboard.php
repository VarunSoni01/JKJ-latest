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
            height: 300px;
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
                        <div class="campaign-container" id="campaignContainer">
                            <!-- Campaign cards will be inserted here -->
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
                                    style="max-width: 100%; width: 100%; height: 100px; resize: both; overflow: auto;"></textarea>
                            </div>
                            <div class="form-group-allotment">
                                <label for="dropdownAllotment">Campaigns</label>
                                <select id="campaignNameSelect" class="form-control-allotment">
                                </select>
                            </div>
                            <div class="form-group-allotment">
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
                    document.querySelector(".page-name").textContent = "Users";
                });

            // side nav bar add campaign links click event
            document
                .getElementById("addCampaignLink")
                .addEventListener("click", function() {
                    document.getElementById("campaignTable").style.display = "none";
                    document.getElementById("userTable").style.display = "none";
                    document.getElementById("addCampaignForm").style.display = "block";
                    document.querySelector(".page-name").textContent = "Add Campaign";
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
                        container.innerHTML = '<p class="text-center">No campaigns found.</p>';
                        return;
                    }

                    campaigns.forEach((campaign, index) => {
                        const card = document.createElement("div");
                        card.className = "campaign-card";

                        // Create card content with thumbnail if available
                        let cardContent = `<div class="campaign-title">${index + 1}. ${campaign.campaign_name}</div>`;

                        if (campaign.campaign_thumbnail) {
                            cardContent = `
                                <img src="<?php echo base_url(); ?>${campaign.campaign_thumbnail}" 
                                     alt="${campaign.campaign_name}" 
                                     style="width: 100%; height: 150px; object-fit: cover; border-radius: 8px 8px 0 0;">
                                <div class="campaign-title" style="padding: 10px;">${index + 1}. ${campaign.campaign_name}</div>
                            `;
                        }

                        card.innerHTML = cardContent;

                        // Add click event for redirect
                        card.onclick = () => {
                            const encodedId = encodeURIComponent(campaign.campaign_id);
                            window.location.href = `?page=showcampaign&campaign=${encodedId}`;
                        };

                        container.appendChild(card);
                    });
                } catch (error) {
                    console.error("Error:", error);
                    alert("Failed to load campaigns. Please try again.");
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

            // Function to delete a campaign
            async function deleteCampaign(documentId, campaignName) {
                document.getElementById("spinner-overlay").style.display = "flex";
                if (confirm("Are you sure you want to delete?")) {
                    try {
                        document.getElementById("spinner-overlay").style.display = "flex";
                        await firestore.collection(campaignName).doc(documentId).delete();

                        // Delete campaign if it is empty
                        const collectionRef = firestore.collection(campaignName);
                        const snapshot = await collectionRef.get();
                        if (snapshot.empty) {
                            // Find and delete the document in "campaign-name" where the id field matches campaignName
                            const campaignSnapshot = await firestore.collection("campaign-name").where("id", "==", campaignName).get();

                            if (!campaignSnapshot.empty) {
                                const batch = firestore.batch();
                                campaignSnapshot.forEach((doc) => {
                                    batch.delete(doc.ref);
                                });
                                await batch.commit();
                                console.log(`Deleted campaign entry with id: ${campaignName}`);
                            }
                        }


                        alert("Deletion Successfull!");
                    } catch (error) {
                        console.error("Error deleting campaign:", error);
                        alert("Failed to delete campaign. Please try again.");
                    } finally {
                        document.getElementById("spinner-overlay").style.display = "none";
                    }
                }
                window.location.reload();
            }

            // Function to toggle the status of a campaign
            async function toggleStatus(documentId, currentStatus, campaignName) {
                document.getElementById("spinner-overlay").style.display = "flex";
                try {
                    document.getElementById("spinner-overlay").style.display = "flex";
                    const newStatus = currentStatus === "Active" ? "Inactive" : "Active";
                    await firestore
                        .collection(campaignName)
                        .doc(documentId)
                        .update({
                            status: newStatus
                        });
                    alert("status updated successfully!");
                } catch (error) {
                    console.error("Error updating status:", error);
                    alert("Failed to update status. Please try again.");
                } finally {
                    document.getElementById("spinner-overlay").style.display = "none";
                }
                window.location.reload();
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

            function getSelectedRows() {
                const selectedRows = [];
                document
                    .querySelectorAll(".row-checkbox:checked")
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

            async function deleteSelectedRowsBK() {
                const selectedRows = getSelectedRows(); // Retrieve selected row document IDs
                console.log(selectedRows);

                if (selectedRows.length === 0) {
                    alert("No rows selected.");
                    return;
                }

                if (confirm("Are you sure you want to delete the selected rows?")) {
                    document.getElementById("spinner-overlay").style.display = "flex";
                    try {
                        const firestoreBatch = firestore.batch();
                        const campaignCheckMap = new Map(); // Track campaigns to check if empty

                        // Delete selected documents
                        selectedRows.forEach((row) => {
                            const docRef = firestore.collection(row.campaignName).doc(row.documentId);
                            firestoreBatch.delete(docRef);

                            // Track campaign names for empty check
                            if (!campaignCheckMap.has(row.campaignName)) {
                                campaignCheckMap.set(row.campaignName, firestore.collection(row.campaignName));
                            }
                        });

                        // Commit batch delete
                        await firestoreBatch.commit();
                        console.log("Documents deleted successfully");

                        // Check if campaign collections are empty
                        for (const [campaignName, collectionRef] of campaignCheckMap) {
                            const snapshot = await collectionRef.get();
                            if (snapshot.empty) {
                                // Find and delete the document in "campaign-name" where the id field matches campaignName
                                const campaignSnapshot = await firestore.collection("campaign-name").where("id", "==", campaignName).get();

                                if (!campaignSnapshot.empty) {
                                    const batch = firestore.batch();
                                    campaignSnapshot.forEach((doc) => {
                                        batch.delete(doc.ref);
                                    });
                                    await batch.commit();
                                    console.log(`Deleted campaign entry with id: ${campaignName}`);
                                }
                            }
                        }

                        alert("Selected campaigns deleted successfully!");

                        // Remove deleted rows from DOM
                        selectedRows.forEach((row) => {
                            const rowElement = document.getElementById(`row-${row.documentId}`);
                            if (rowElement) {
                                rowElement.remove();
                            }
                        });

                        // Refresh the page
                        window.location.reload();
                    } catch (error) {
                        console.error("Error deleting campaigns:", error);
                        alert("Failed to delete some or all campaigns. Please try again.");
                    } finally {
                        document.getElementById("spinner-overlay").style.display = "none";
                    }
                }
            }

            async function deleteUserSelectedRows() {
                const selectedRows = getUserSelectedRows(); // Retrieve selected row document IDs
                console.log(selectedRows);
                if (selectedRows.length === 0) {
                    alert("No rows selected.");
                    return;
                }

                if (confirm("Are you sure you want to delete the selected rows?")) {
                    document.getElementById("spinner-overlay").style.display = "flex";
                    try {
                        const deletePromises = selectedRows.map((row) =>
                            firestore
                            .collection(row.campaignName)
                            .doc(row.documentId)
                            .delete()
                        );

                        // Wait for all delete operations to complete
                        await Promise.all(deletePromises);

                        alert("Selected users deleted successfully!");
                        // Optionally, remove rows from DOM instead of reloading
                        selectedRows.forEach((row) => {
                            const rowElement = document.getElementById(
                                `row-${row.documentId}`
                            );
                            if (rowElement) {
                                rowElement.remove();
                            }
                        });

                        // Refresh the page
                        window.location.reload();
                    } catch (error) {
                        console.error("Error deleting campaigns:", error);
                        alert("Failed to delete some or all campaigns. Please try again.");
                    } finally {
                        document.getElementById("spinner-overlay").style.display = "none";
                    }
                }
            }


            async function updateCampaignNameSelection() {
                const campaigns = [];
                document.getElementById("spinner-overlay").style.display = "flex";
                try {
                    // Fetch all campaign names from the 'campaign-name' collection
                    const campaignNameRef = firestore.collection("campaign-name");
                    const campaignNameSnapshot = await campaignNameRef.get();

                    // Get the select element
                    const campaignSelect = document.getElementById("campaignNameSelect");

                    // Clear existing options
                    campaignSelect.innerHTML = '';

                    const campaignNames = campaignNameSnapshot.docs.map(
                        (doc) => doc.data().name
                    );
                    var i = 1;

                    const optionBlank = document.createElement("option");
                    optionBlank.value = "";
                    optionBlank.text = "Select campaign";
                    campaignSelect.appendChild(optionBlank);
                    // Fetch all data from each campaign collection
                    for (const campaignName of campaignNames) {
                        console.log(campaignName)
                        const option = document.createElement("option");
                        option.value = campaignName;
                        option.text = campaignName;
                        campaignSelect.appendChild(option);
                    }
                } catch (e) {

                }
                document.getElementById("spinner-overlay").style.display = "none";
            }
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

                console.log("Here");
                updateCampaignNameSelection();
                updateUserNumbers();
                document.getElementById("inputFieldAllotment").value = usersArray.join("\n");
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
                const campaignName = document.getElementById('campaignNameSelect').value;
                const operationType = document.getElementById('operationType').value;
                const mobileNumbersArray = mobileNumbers ? mobileNumbers.split('\n') : [];
                const validMobileNumbers = mobileNumbersArray.filter(num => /^[0-9]{10}$/.test(num));
                const invalidMobileNumbers = mobileNumbersArray.filter(num => !/^[0-9]{10}$/.test(num));

                console.log(validMobileNumbers);
                if (validMobileNumbers.length === 0 || invalidMobileNumbers.length > 0) {
                    alert('Please enter valid mobile numbers');
                    return;
                } else if (!campaignName || campaignName === '') {
                    alert('Please select a valid campaign.');
                    return;
                } else if (!operationType || operationType === '') {
                    alert('Please select a valid operation type.');
                    return;
                }

                // Log the values (or perform other actions)
                // console.log('Mobile Numbers:', mobileNumbers);
                // console.log('Selected Campaign:', campaignName);
                // console.log('Operation Type:', operationType);

                updateCampaigns(mobileNumbersArray, campaignName, operationType);

                // You can now use these values to perform further actions, such as sending them to a server
            });

            // Assuming you have initialized Firebase and have access to the Firestore instance (db)
            async function updateCampaigns(mobileNumbersArray, campaignName, operationType) {
                document.getElementById("spinner-overlay").style.display = "flex";
                const operationMessage = "Operation completed successfully";
                for (const mobileNumber of mobileNumbersArray) {
                    const userDocRef = firestore.collection("users").doc(mobileNumber);

                    try {
                        const userDoc = await userDocRef.get();
                        if (!userDoc.exists) {
                            if (operationType === 'add') {
                                const user_id = Math.random().toString(36).substring(2, 15);
                                const registration_date = firebase.firestore.FieldValue.serverTimestamp();
                                const last_update = firebase.firestore.FieldValue.serverTimestamp();

                                // Add the user to Firestore
                                await userDocRef.set({
                                    MobileNumber: mobileNumber,
                                    user_id: user_id,
                                    status: "active",
                                    registration_date: registration_date,
                                    last_update: last_update,
                                    campaigns: [campaignName] // Add campaign directly while registering
                                });
                            }
                            // console.log(`No document found for mobile number: ${mobileNumber}`);
                            continue;
                        }

                        const campaigns = userDoc.data().campaigns || [];

                        if (operationType === 'add') {
                            // Add the campaign if it's not already in the array
                            if (!campaigns.includes(campaignName)) {
                                await userDocRef.update({
                                    campaigns: firebase.firestore.FieldValue.arrayUnion(campaignName)
                                });
                                // console.log(`Campaign added for mobile number: ${mobileNumber}`);
                            } else {
                                // console.log(`Campaign already exists for mobile number: ${mobileNumber}`);
                            }
                        } else if (operationType === 'remove') {
                            // Remove the campaign if it exists in the array
                            if (campaigns.includes(campaignName)) {
                                await userDocRef.update({
                                    campaigns: firebase.firestore.FieldValue.arrayRemove(campaignName)
                                });
                                // console.log(`Campaign removed for mobile number: ${mobileNumber}`);
                            } else {
                                // console.log(`Campaign does not exist for mobile number: ${mobileNumber}`);
                            }
                        }
                    } catch (error) {
                        // console.error(`Error updating document for mobile number: ${mobileNumber}`, error);
                    }
                }
                alert(operationMessage);
                window.location.reload();
            }

            async function updateUserNumbers() {

                try {
                    // Reference Firestore collection
                    const usersCollection = firestore.collection("users");

                    // Fetch documents from the collection
                    // const snapshot = await usersCollection.get();
                    const snapshot = await usersCollection.orderBy("registration_date", "asc").get();

                    if (!snapshot.empty) {
                        let i = 1;
                        snapshot.forEach((doc) => {
                            const user = doc.data();
                            usersArray.push(user.MobileNumber);
                            // console.log(user.MobileNumber);
                        });
                        if (usersArray.length > 0) {
                            document.getElementById("inputFieldAllotment").value = usersArray.join("\n");
                        }
                    }

                } catch (e) {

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
        </script>
</body>

</html>