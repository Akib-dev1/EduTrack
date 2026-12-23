const params = new URLSearchParams(window.location.search);

const error = params.get("error");

const errorMessage = document.getElementById("loginErr");
const loginForm = document.getElementById("login-form");

if (error === "empty")
{
    errorMessage.textContent = "Username and password are required.";
}
else if (error === "invalid")
{
    errorMessage.textContent = "Invalid username or password.";
}
else if (error === "unauthorized")
{
    errorMessage.textContent = "Please log in to continue.";
}

// Required fields can stop the form before PHP receives it.
loginForm.addEventListener("invalid", function () {
    errorMessage.textContent = "Username and password are required.";
}, true);

// Check again if the browser restores this page with the Back button.
window.addEventListener("pageshow", function () {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "Controller/LoginController.php?checkSession=1", true);
    xhr.responseType = "json";

    xhr.onload = function () {
        if (xhr.status === 200 && xhr.response && xhr.response.dashboard)
        {
            window.location.replace(xhr.response.dashboard);
        }
    };

    xhr.send();
});
