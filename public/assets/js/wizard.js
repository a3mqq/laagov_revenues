let args = {
    "wz_nav_style": "tabs", // dots, tabs, progress
    "wz_ori" : "horizontal",
    "wz_button_style":"btn btn-primary btn-sm",
    "next":"التالي",
    "prev":"السابق",
    "finish":"حفظ",
    "buttons": true,
    "navigation": 'all' // buttons, nav, all
};

const wizard = new Wizard(args);

wizard.init();
document.addEventListener("submitWizard", function (e) {
	document.getElementById('formWizard').submit();
});