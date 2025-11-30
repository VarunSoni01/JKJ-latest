


function setCookie(name, value, days) {
    const date = new Date();
    date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
    const expires = "expires=" + date.toUTCString();
    document.cookie = name + "=" + encodeURIComponent(value) + ";" + expires + ";path=/"; // Set path to root
}

async function fetchCampaigns() {
    console.log("Fetching campaigns...");

    const campaignsContainer = document.getElementById('campaignsContainer');
    campaignsContainer.innerHTML = `
        <div class="loader-container">
            <div class="spinner"></div>
            <p>Loading campaigns...</p>
        </div>
    `;

    try {
        console.log("Fetching list");
        // Fetch campaigns from API
        const response = await fetch(baseUrl + 'api/get-campaigns', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        if (!response.ok) {
            throw new Error('Failed to fetch campaigns');
        }

        const result = await response.json();

        if (result.status === 'error') {
            console.error('Error fetching campaigns:', result.message);
            campaignsContainer.innerHTML = '<p style="text-align:center; color:red;">Error loading campaigns.</p>';
            return;
        }

        const campaigns = result.campaigns;
        console.log("Campaigns:", campaigns);

        // Clear loader
        campaignsContainer.innerHTML = '';

        if (!campaigns || campaigns.length === 0) {
            campaignsContainer.innerHTML = '<p style="text-align:center;">No campaigns found.</p>';
            return;
        }

        campaigns.forEach(campaign => {
            const campaignName = campaign.campaign_name || "Unnamed Campaign";
            const campaignUid = campaign.campaign_id || campaign.campaign_uid;
            const campaignThumbnail = campaign.campaign_thumbnail
                ? baseUrl + campaign.campaign_thumbnail
                : baseUrl + "assets/images/jkj-logo.png";

            // Create container for each campaign
            const campaignContainer = document.createElement('div');
            campaignContainer.className = "campaign-container";

            // Campaign image
            const campaignImage = document.createElement('img');
            campaignImage.alt = campaignName;
            campaignImage.className = "thumbnail";
            campaignImage.src = baseUrl + "assets/images/image-loading-placeholder.png"; // Placeholder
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
                campaignImage.src = baseUrl + "assets/images/jkj-logo.png";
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
                window.location = baseUrl + `campaign/${encodeURIComponent(campaignUid)}`;
            });
        });

    } catch (error) {
        console.error("Error fetching campaigns:", error);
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


// Initialize authentication and page load
async function initializePage() {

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
