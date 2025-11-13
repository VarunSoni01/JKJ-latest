//OTPLess Helper Script to initialise the SDK

let OTPlessSignin = null;
async function OTPlessSdk() {
  return new Promise(async (resolve) => {
    if (document.getElementById("otpless-sdk") && OTPlessSignin)
      return resolve();

    // Loading the script if it's not already loaded

    const script = document.createElement("script");
    script.src = "https://otpless.com/v4/headless.js";
    script.id = "otpless-sdk";

    // Get your app id from https://otpless.com/dashboard/customer/dev-settings

    script.setAttribute("data-appid", "ZRYR471I655HEUQMBQ83");

    // Initializing the OTPless SDK when the script loads with the callback function

    script.onload = function () {
      const OTPless = Reflect.get(window, "OTPless");
      OTPlessSignin = new OTPless(callback);
      resolve();
    };
    document.head.appendChild(script);
  });
}

async function hitOTPlessSdk(params) {
  await OTPlessSdk();

  const { requestType, request } = params;

  return await OTPlessSignin[requestType](request);
}

const callback = (eventCallback) => {
  // console.log({ eventCallback });

  const ONETAP = () => {
    const { response } = eventCallback;

    // console.log({ response, token: response.token });

    // Replace the following code with your own logic
    // console.log(response);
    // alert(JSON.stringify(response));
    // location.reload();
  };

  const OTP_AUTO_READ = () => {
    const {
      response: { otp },
    } = eventCallback;

    // YOUR OTP FLOW

    const otpInput = document.getElementById("otp-input");

    otpInput.value = otp;
  };

  const FAILED = () => {
    const { response } = eventCallback;

    // console.log({ response });
  };

  const FALLBACK_TRIGGERED = () => {
    const { response } = eventCallback;
  };

  const EVENTS_MAP = {
    ONETAP,
    OTP_AUTO_READ,
    FAILED,
    FALLBACK_TRIGGERED,
  };

  if ("responseType" in eventCallback) EVENTS_MAP[eventCallback.responseType]();
};

async function initiate(phoneNumber) {
  // const phoneNumber = inputMobile.value;

  const request = {
    channel: "PHONE",
    phone: phoneNumber,
    countryCode: "+91",
    expiry: "60", //Headless request can be customized with custom expiry.
  };
  const initiate = await hitOTPlessSdk({
    requestType: "initiate",
    request,
  });
  // console.log("Varun");
  // console.log(initiate.statusCode);
  if (initiate.statusCode == 200) {
    document.getElementById('otp-field').hidden = false;
    document.getElementById('otp-button').textContent = 'Submit OTP';
    document.getElementById('spinner-overlay').style.display = 'none';
    alert("OTP sent successfully");
  } else {
    document.getElementById('spinner-overlay').style.display = 'none';
    alert("Error sending OTP");
  }
  // console.log({ initiate });
  return ({ initiate });
}

async function verify(phone, otp) {
  // const phone = inputMobile.value;
  // const otp = otpInput.value;

  const verify = await hitOTPlessSdk({
    requestType: "verify",
    request: {
      channel: "PHONE",
      phone: phone,
      otp: otp,
      countryCode: "+91",
    },
  });

  return verify;
}

OTPlessSdk();
