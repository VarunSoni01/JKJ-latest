<!DOCTYPE html>
<html lang="en">

<head>
    <title>Jeevan Ka Jal</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="./images/jkj-logo.png" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/util.css'); ?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/css/main.css'); ?>">

    <script src="https://www.gstatic.com/firebasejs/9.21.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.21.0/firebase-auth-compat.js"></script>

    <style>
        /* Spinner overlay styles */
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

        /* Dialog box */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(3px);
            animation: fadeIn 0.3s ease-in-out;
        }

        .modal-box {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
            text-align: center;
            animation: slideIn 0.3s ease-in-out;
        }

        .modal-box h2 {
            margin-top: 0;
            color: #333;
            font-size: 22px;
        }

        .modal-box p {
            color: #555;
            margin: 20px 0;
            line-height: 1.5;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .modal-btn {
            padding: 10px 18px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }

        .modal-btn.contact {
            background-color: #007bff;
            color: white;
        }

        .modal-btn.contact:hover {
            background-color: #0056b3;
        }

        .modal-btn.cancel {
            background-color: #ddd;
            color: #333;
        }

        .modal-btn.cancel:hover {
            background-color: #aaa;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: scale(0.95);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>


    <script id="otpless-sdk" src="https://otpless.com/v4/headless.js" data-appid="ZRYR471I655HEUQMBQ83"></script>

</head>


<body style="background-color: #666666;">


    <!-- Custom Dialog Modal -->
    <!-- Modal Overlay -->
    <!-- Modal -->
    <div class="modal fade" id="contactSupportModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document"> <!-- Centered -->
            <div class="modal-content" style="border-radius: 15px; overflow: hidden;">

                <div class="modal-header" style="background-color: #f8f9fa; border-bottom: none;">
                    <h5 class="modal-title" style="color: #c0392b; font-weight: bold;">Mobile Number Not Found</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 28px; outline: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" style="text-align: center; padding: 25px 20px;">
                    <p style="color: #555; font-size: 16px; font-family: sans-serif;">
                        The number you entered is not registered or is inactive.<br>
                        Would you like to contact support?
                    </p>
                </div>

                <div class="modal-footer justify-content-center" style="border-top: none; padding-bottom: 25px;">
                    <a href="tel:+919179185316" class="btn"
                        style="background-color: #27ae60; color: white; padding: 8px 25px; border-radius: 25px; font-weight: 600; font-family: sans-serif;">
                        📞 Contact Us
                    </a>
                    <button type="button" class="btn" data-bs-dismiss="modal"
                        style="background-color: #aaa; color: white; padding: 8px 25px; border-radius: 25px; font-weight: 600; font-family: sans-serif;">
                        Cancel
                    </button>
                </div>

            </div>
        </div>
    </div>




    <div class="limiter">
        <div class="container-login100">
            <div class="wrap-login100">
                <form class="login100-form validate-form">
                    <span class="login100-form-title p-b-43">
                        Login to continue
                    </span>

                    <div class="wrap-input100 validate-input"
                        data-validate="Valid mobile number is required: 10 digits">
                        <input class="input100" type="text" id="mobile" name="mobile" pattern="\d{10}"
                            title="Please enter exactly 10 digits" maxlength="10" required>
                        <span class="focus-input100"></span>
                        <span class="label-input100">Mobile Number</span>
                    </div>

                    <div class="wrap-input100 validate-input" data-validate="Valid OTP is required: 6 digits"
                        id="otp-field" hidden>
                        <input class="input100" type="text" id="otp" name="otp" pattern="\d{6}"
                            title="Please enter exactly 6 digits" required>
                        <span class="focus-input100"></span>
                        <span class="label-input100">OTP</span>
                    </div>


                    <div class="flex-sb-m w-full p-t-3 p-b-32" id="resend-otp" style="display: none;">
                        <div class="contact100-form-checkbox">
                        </div>

                        <div>
                            <a href="#" class="txt1">
                                Resend OTP?
                            </a>
                        </div>
                    </div>

                    <div id="recaptcha-container"></div>

                    <div class="container-login100-form-btn">
                        <button type="button" class="login100-form-btn" id="otp-button">
                            Send OTP
                        </button>
                    </div>


                    <div class="text-center p-t-46 p-b-20">
                        <span class="txt2">
                            or sign up using
                        </span>
                    </div>

                    <div class="login100-form-social flex-c-m">
                        <a href="#" class="login100-form-social-item flex-c-m bg1 m-r-5">
                            <i class="fa fa-facebook-f" aria-hidden="true"></i>
                        </a>

                        <a href="#" class="login100-form-social-item flex-c-m bg2 m-r-5">
                            <i class="fa fa-twitter" aria-hidden="true"></i>
                        </a>
                    </div>
                </form>

                <div class="login100-more"
                    style="background-image: url('<?php echo base_url("assets/images/bg-04.jpg"); ?>'); background-size:cover; background-position: center; background-repeat: no-repeat;">
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Spinner overlay -->
    <div class="spinner-overlay" id="spinner-overlay">
        <div class="spinner-border text-light" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-storage-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"></script>
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


    <script src="<?php echo base_url('assets/js/backend.js'); ?>"></script>

    <script>
        $('.input100').each(function() {
            $(this).on('blur', function() {
                if ($(this).val().trim() != "") {
                    $(this).addClass('has-val');
                } else {
                    $(this).removeClass('has-val');
                }
            })
        });

        function showContactDialog() {
            document.getElementById('contactDialog').style.display = 'flex';
        }

        function closeDialog() {
            document.getElementById('contactDialog').style.display = 'none';
        }

        function contactSupport() {
            window.location.href = "tel:+919179185316";
        }



        function toggleOTP() {
            var mobileInput = document.querySelector('input[name="mobile"]');
            var mobileNumber = mobileInput.value;
            var otpField = document.getElementById('otp-field');
            var resendOtp = document.getElementById('resend-otp');
            var otpButton = document.getElementById('otp-button');

            // Check if the mobile number is a valid 10 digit number
            if (/^\d{10}$/.test(mobileNumber)) {
                if (otpField.hidden) {
                    otpField.hidden = false;
                    resendOtp.style.display = 'block';
                    otpButton.textContent = 'Submit OTP';
                } else {
                    // Submit the form or handle OTP submission
                }
            } else {
                alert('Please enter a valid 10 digit mobile number.');
            }
        }

        const sendOTP = () => {
            // const auth = firebase.auth();
            // console.log("Sending OTP");
            const mobileNumber = document.getElementById('mobile').value;
            if (/^\d{10}$/.test(mobileNumber)) {
                // console.log(mobileNumber);
                const phoneNumber = `+91${mobileNumber}`;
                const result = initiate(mobileNumber);

                // console.log('result is - ' + result);
                document.getElementById('spinner-overlay').style.display = 'flex';
            } else {
                alert('Please enter a valid 10 digit mobile number.');
            }
        };

        // Verify OTP
        const verifyOTP = async () => {
            // console.log('verifying');
            const mobileNumber = document.getElementById('mobile').value;
            const otp = document.getElementById('otp').value;

            if (/^\d{6}$/.test(otp)) {
                // console.log("Verifying OTP");
                // Show spinner
                document.getElementById('spinner-overlay').style.display = 'flex';

                try {
                    const verifyResult = await verify(mobileNumber, otp);
                    if (verifyResult.statusCode == 200) {
                        checkAndUpdateNumber(mobileNumber);
                        // document.getElementById('spinner-overlay').style.display = 'none';
                    } else {
                        document.getElementById('spinner-overlay').style.display = 'none';
                        sendOTP();
                        alert("Invalid OTP. Please try again.");
                    }
                } catch (error) {
                    console.error("Error during verification:", error);
                    alert("An error occurred during verification. Please try again.");
                }
            } else {
                alert("Invalid OTP format. Please enter exactly 6 digits.");
            }
        };

        // Check if user is already verified within the last 2 hours
        const checkVerificationStatus = () => {
            const isVerified = localStorage.getItem('isVerified');
            const verificationTime = localStorage.getItem('verificationTime');
            const currentTime = new Date().getTime();
            const sevenDays = 7 * 24 * 60 * 60 * 1000; // 7 days in milliseconds

            if (isVerified && verificationTime && (currentTime - verificationTime < sevenDays)) {
                // Redirect to image-content.html if verified within the last 2 hours
                window.location.href = '<?php echo base_url('assets/select-approach.html'); ?>';
                // console.log("Updated");
            } else {
                // console.log("Not Updated");
            }
        };

        // Call the checkVerificationStatus function on page load
        window.onload = checkVerificationStatus();

        // Add event listener for OTP submission
        document.getElementById('otp-button').addEventListener('click', async () => {
            const mobileInput = document.getElementById('mobile');
            const mobileNumber = mobileInput.value.trim();

            if (!document.getElementById('otp-field').hidden) {
                verifyOTP();
            } else {
                const isValid = /^\d{10}$/.test(mobileNumber);
                if (!isValid) {
                    alert("Please enter a valid 10-digit mobile number.");
                    return false;
                }
                const exists = await checkMobileInFirestore(mobileNumber);
                // sendOTP();
                if (exists) {
                    sendOTP(); // Proceed with sending OTP
                } else {
                    $('#contactSupportModal').modal('show');
                }
            }
        });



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

        const app = firebase.initializeApp(firebaseConfig);

        const db = firebase.firestore();

        async function checkMobileInFirestore(mobileNumber) {
            try {
                const querySnapshot = await firebase.firestore()
                    .collection("users") // replace with your collection name
                    .where("MobileNumber", "==", mobileNumber)
                    .where("status", "==", "active")
                    .get();

                return !querySnapshot.empty;
            } catch (error) {
                console.error("Error checking Firestore:", error);
                alert("Something went wrong. Please try again.");
                return false;
            }
        }

        async function checkAndUpdateNumber(mobileNumber) {
            const usersRef = db.collection("users");
            const userDoc = usersRef.doc(mobileNumber);

            try {
                const docSnapshot = await userDoc.get();

                if (docSnapshot.exists) {
                    const userData = docSnapshot.data();
                    const userStatus = userData.status;
                    // Update the 'last_update' timestamp
                    await userDoc.update({
                        last_update: firebase.firestore.FieldValue.serverTimestamp()
                    });
                    if (userStatus == "active") {
                        const date = new Date();
                        date.setTime(date.getTime() + (7 * 24 * 60 * 60 * 1000)); // 7 day in milliseconds
                        const expires = "expires=" + date.toUTCString();
                        document.cookie = `mobileNumber=${mobileNumber};${expires};path=/`;
                        localStorage.setItem('isVerified', 'true');
                        localStorage.setItem('verificationTime', new Date().getTime());

                        window.location.href = '<?php echo base_url('assets/select-approach.html'); ?>';
                    } else {
                        alert("Your account is deactivated. Please contact support.");
                    }
                    // console.log("User updated successfully.");
                } else {
                    // Create a new document with the specified fields
                    const user_id = Math.random().toString(36).substring(2, 15); // Generate a random user_id
                    const registration_date = firebase.firestore.FieldValue.serverTimestamp();
                    const last_update = firebase.firestore.FieldValue.serverTimestamp();
                    const campaigns = []; // Initialize campaigns array

                    await userDoc.set({
                        MobileNumber: mobileNumber,
                        user_id: user_id,
                        status: "active",
                        registration_date: registration_date,
                        last_update: last_update,
                        campaigns: campaigns
                    });

                    const date = new Date();
                    // date.setTime(date.getTime() + (1 * 24 * 60 * 60 * 1000)); // 1 day in milliseconds
                    date.setTime(date.getTime() + (7 * 24 * 60 * 60 * 1000)); // 7 days in milliseconds

                    const expires = "expires=" + date.toUTCString();
                    document.cookie = `mobileNumber=${mobileNumber};${expires};path=/`;
                    localStorage.setItem('isVerified', 'true');
                    localStorage.setItem('verificationTime', new Date().getTime());

                    window.location.href = '<?php echo base_url('assets/select-approach.html'); ?>';
                    // console.log("User added successfully.");
                }
            } catch (error) {
                console.error("Error checking and updating user:", error);
                alert("An error occurred. Please try again.");
            }
            document.getElementById('spinner-overlay').style.display = 'none';
        }
    </script>


</body>

</html>