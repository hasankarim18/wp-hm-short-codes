document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".hm-copy-btn");
  buttons.forEach((button) => {
    button.addEventListener("click", function () {
      const text = this.getAttribute("data-copy");
      navigator.clipboard.writeText(text).then(() => {
        this.textContent = "Copied!";
        setTimeout(() => (this.textContent = "Copy"), 2000);
      });
    });
  });
});
