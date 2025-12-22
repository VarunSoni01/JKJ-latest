const checkVerificationStatus = async () => {
    const isVerified = localStorage.getItem('isVerified');
    const verificationTime = localStorage.getItem('verificationTime');
    const userNumber = localStorage.getItem('userNumber');
    const userToken = localStorage.getItem('userToken');
    const expiryTime = localStorage.getItem('expiryTime');

    console.log(isVerified, verificationTime, userNumber, userToken, expiryTime);



    if (isVerified === 'true' && userNumber && userToken) {
        // Prepare API request
        // const apiUrl = baseUrl + 'update-user-token';
        // const apiUrl = baseUrl + 'update-user-token';
        const apiUrl = baseUrl + 'validate-user';
        const requestData = {
            user_number: userNumber,
            user_token: userToken
        };

        try {
            // Call API to verify token
            const response = await fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(requestData)
            });

            const data = await response.json();

            if (data.success) {
                console.log("Token is valid");
                return true;
            } else {
                // Token expired or invalid, clear localStorage
                localStorage.removeItem('isVerified');
                localStorage.removeItem('verificationTime');
                localStorage.removeItem('userNumber');
                localStorage.removeItem('userToken');
                localStorage.removeItem('expiryTime');
                return false;
            }
        } catch (error) {
            console.error('Error verifying token:', error);
            return false;
        }
    }

    console.log("No verification data found");
    return false;
};