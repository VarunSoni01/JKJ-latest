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
firebase.initializeApp(firebaseConfig);

// Get a reference to the Firestore instance
const db = firebase.firestore();

// Token authentication function
async function authenticateWithToken() {
    const urlParams = new URLSearchParams(window.location.search);
    const token = urlParams.get('token');
    const mobileNumber = urlParams.get('mobile');

    if (!token || !mobileNumber) {
        return false; // No token in URL
    }

    try {
        // Query the auth-tokens collection
        const tokensRef = db.collection('auth-tokens');
        const tokenQuery = await tokensRef
            .where('token', '==', token)
            .where('mobileNumber', '==', mobileNumber)
            .limit(1)
            .get();

        if (tokenQuery.empty) {
            alert('Invalid authentication link.');
            window.location.href = window.location.pathname; // Remove query params
            return false;
        }

        const tokenDoc = tokenQuery.docs[0];
        const tokenData = tokenDoc.data();

        // Check if token is already used
        if (tokenData.used) {
            alert('This link has already been used and is no longer valid.');
            window.location.href = window.location.pathname;
            return false;
        }

        // Check if token is expired
        const now = firebase.firestore.Timestamp.now();
        if (tokenData.expiresAt < now) {
            alert('This link has expired. Please request a new one.');
            window.location.href = window.location.pathname;
            return false;
        }

        // Mark token as used
        await tokenDoc.ref.update({
            used: true,
            usedAt: firebase.firestore.FieldValue.serverTimestamp()
        });

        // Save user session
        setCookie('mobileNumber', mobileNumber, 28); // 7 days
        localStorage.setItem('isVerified', 'true');
        localStorage.setItem('verificationTime', new Date().getTime().toString());

        // Redirect to clean URL without token
        window.location.href = window.location.pathname;
        return true;

    } catch (error) {
        console.error('Error authenticating token:', error);
        alert('Authentication failed. Please try again.');
        return false;
    }
}

function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    const expires = "expires=" + date.toUTCString();
    document.cookie = name + "=" + encodeURIComponent(value) + ";" + expires + ";path=/"; // Set path to root
}

async function fetchCampaigns() {
    console.log("Fetching campaigns...");
    try {
        // Retrieve the mobile number from the cookie
        // const mobileNumber = getCookie('mobileNumber');
        // if (!mobileNumber) {
        //     window.location = "";
        //     return;
        // }

        // // Fetch user data
        // const userDocRef = db.collection("users").doc(mobileNumber);
        // const userDoc = await userDocRef.get();

        // if (!userDoc.exists) {
        //     alert(`No document found for mobile number: ${mobileNumber}`);
        //     return;
        // }

        // const userData = userDoc.data();
        // const userCampaigns = userData.campaigns || [];

        // // Fetch default campaign names
        // const defaultCollectionRef = db.collection("Default");
        // const querySnapshot = await defaultCollectionRef.get();

        // const defaultNames = [];
        // querySnapshot.forEach((doc) => {
        //     const name = doc.data().name;
        //     if (name) defaultNames.push(name);
        // });

        // fetch all campaigns for testing
        const userCampaigns = [];
        const defaultNames = [];

        const campaignsRef = db.collection("campaign-name");
        const querySnapshot = await campaignsRef.get();

        querySnapshot.forEach((doc) => {
            const name = doc.data().name;
            if (name) defaultNames.push(name);
        });



        // Combine user-specific and default campaigns
        const allCampaigns = [...new Set([...userCampaigns, ...defaultNames])]; // remove duplicates

        if (allCampaigns.length === 0) {
            alert('No campaigns found for this user.');
            return;
        }

        // Fetch campaign details from "campaign-name" collection
        const campaignNameRef = db.collection("campaign-name");
        const campaignNameSnapshot = await campaignNameRef
            .where('name', 'in', allCampaigns)
            .get();

        const campaignsContainer = document.getElementById('campaignsContainer');
        // campaignsContainer.innerHTML = ''; // Clear previous content
        campaignsContainer.innerHTML = `
            <div class="loader-container">
                <div class="spinner"></div>
                <p>Loading campaigns...</p>
            </div>
        `;

        if (campaignNameSnapshot.empty) {
            campaignsContainer.innerHTML = '<p style="text-align:center;">No campaigns found.</p>';
            return;
        } else {
            // Once campaigns are fetched, replace loader
            campaignsContainer.innerHTML = ''; // Clear loader before appending campaigns
        }

        campaignNameSnapshot.forEach(doc => {
            const campaignData = doc.data();
            const campaignName = campaignData.name || "Unnamed Campaign";
            const campaignThumbnail = campaignData.thumbnail || baseUrl + "assets/images/default-thumbnail.png";

            // Create container for each campaign
            const campaignContainer = document.createElement('div');
            campaignContainer.className = "campaign-container";

            // Campaign image
            const campaignImage = document.createElement('img');
            // campaignImage.src = campaignThumbnail;
            campaignImage.alt = campaignName;
            campaignImage.className = "thumbnail";
            campaignImage.src = baseUrl + "assets/images/image-loading-placeholder.png"; // Small placeholder image
            campaignImage.setAttribute('loading', 'lazy'); // Lazy loading

            // Start loading actual image
            const actualImage = new Image();
            actualImage.src = campaignThumbnail;
            actualImage.onload = () => {
                campaignImage.src = actualImage.src; // Replace placeholder with actual image
            };

            console.log("Loading image for campaign:", campaignName);
            console.log("Image URL:", campaignThumbnail);
            actualImage.onerror = () => {
                console.error("Error loading image for campaign:", campaignName);
            };

            // Campaign details section
            const detailsDiv = document.createElement('div');
            detailsDiv.className = "campaign-details";

            const title = document.createElement('h5');
            title.textContent = campaignName;
            detailsDiv.appendChild(title);

            // Append image and text
            campaignContainer.appendChild(campaignImage);
            campaignContainer.appendChild(detailsDiv);

            // Append to grid
            campaignsContainer.appendChild(campaignContainer);

            // Click handler
            campaignContainer.addEventListener('click', function () {
                // console.log("Clicked:", campaignName);
                // window.location = `/user/image-content.html?campaign=${encodeURIComponent(campaignName)}`;
                window.location = baseUrl + `campaign/${encodeURIComponent(campaignName)}`;
            });
        });

    } catch (error) {
        console.error("Error fetching campaigns:", error);
        const campaignsContainer = document.getElementById('campaignsContainer');
        campaignsContainer.innerHTML = '<p style="text-align:center; color:red;">Error loading campaigns.</p>';
    }
}


function getCookie(name) {
    const cookieArray = document.cookie.split('; ');
    for (let i = 0; i < cookieArray.length; i++) {
        const cookiePair = cookieArray[i].split('=');
        if (cookiePair[0] === name) {
            return decodeURIComponent(cookiePair[1]);
        }
    }
    return null;
}

// Check if user is already verified within the last 2 hours
// const checkVerificationStatus = () => {
//     const isVerified = localStorage.getItem('isVerified');
//     const verificationTime = localStorage.getItem('verificationTime');
//     const currentTime = new Date().getTime();
//     const sevenDays = 7 * 24 * 60 * 60 * 1000; // 7 days in milliseconds

//     if (isVerified && verificationTime && (currentTime - verificationTime < sevenDays)) {
//         console.log("User verified.");
//         return true;
//     } else {
//         console.log(isVerified, verificationTime, currentTime - verificationTime < sevenDays);
//         console.log("User not verified or verification expired.");
//         window.location = baseUrl; // Redirect to home/login page;
//         return false;
//     }
// };

// Initialize authentication and page load
async function initializePage() {
    // First check if there's a token in URL
    // const urlParams = new URLSearchParams(window.location.search);
    // if (urlParams.has('token') && urlParams.has('mobile')) {
    //     // Authenticate with token (will redirect on success)
    //     await authenticateWithToken();
    //     return; // Stop here as authenticateWithToken will redirect
    // }

    // Otherwise check existing session
    try {
        const verificationStatus = await checkVerificationStatus();
        console.log("Verification Status (type):", typeof verificationStatus);
        console.log("Verification Status (value):", verificationStatus);
        console.log("Verification Status (strict check):", verificationStatus === true);

        if (verificationStatus === true) {
            console.log("User verified, loading campaigns...");
            console.log("User Number:", localStorage.getItem('userNumber'));
            // Call the function to fetch and display campaigns
            fetchCampaigns();
        } else {
            console.log("User not verified, verification returned:", verificationStatus);
            window.location = baseUrl; // Redirect to home/login page;
        }
    } catch (error) {
        console.error("Error in initializePage:", error);
    }
}

// Call the initialization function on page load
window.onload = initializePage;
