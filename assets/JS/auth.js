const params = new URLSearchParams(window.location.search);

const error = params.get("error");

const errorMessage = document.getElementById("errorMessage");

if (errorMessage)
{
    if (error === "empty")
    {
        errorMessage.textContent =
            "Username and password are required.";
    }
    else if (error === "invalid")
    {
        errorMessage.textContent =
            "Invalid username or password.";
    }
    else if (error === "unauthorized")
    {
        errorMessage.textContent =
            "Please log in to continue.";
    }
}