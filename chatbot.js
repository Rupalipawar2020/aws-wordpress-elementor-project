document.addEventListener("DOMContentLoaded", function () {
  const options = document.querySelectorAll(".chat-option");

  options.forEach(option => {
    option.addEventListener("click", () => {
      const serviceURL = option.getAttribute("data-url");
      alert("Thanks for your interest! Redirecting...");
      window.location.href = serviceURL;
    });
  });
});
