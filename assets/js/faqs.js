// ============================================
// FAQ ACCORDION FUNCTIONALITY
// ============================================

document.addEventListener("DOMContentLoaded", function () {
  const faqItems = document.querySelectorAll(".faq-item");

  // Function to close all FAQs
  function closeAllFaqs() {
    faqItems.forEach((item) => {
      item.classList.remove("active");
    });
  }

  // Add click event to each FAQ question
  faqItems.forEach((item) => {
    const question = item.querySelector(".faq-question");

    question.addEventListener("click", function (e) {
      e.preventDefault();

      // Check if this FAQ is already open
      const isActive = item.classList.contains("active");

      // Close all FAQs
      closeAllFaqs();

      // If this FAQ wasn't active, open it
      if (!isActive) {
        item.classList.add("active");
      }
    });

    // Keyboard accessibility
    question.addEventListener("keydown", function (e) {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        question.click();
      }
    });

    // Make it focusable
    question.setAttribute("tabindex", "0");
    question.setAttribute("role", "button");
    question.setAttribute("aria-expanded", "false");

    // Update ARIA attributes when FAQ toggles
    const observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (mutation) {
        if (mutation.attributeName === "class") {
          const isExpanded = item.classList.contains("active");
          question.setAttribute("aria-expanded", isExpanded);
        }
      });
    });

    observer.observe(item, { attributes: true });
  });

  // Open first FAQ by default (optional)
  if (faqItems.length > 0 && !window.location.hash) {
    // Uncomment to open first FAQ by default
    // faqItems[0].classList.add('active');
  }

  // Open FAQ based on URL hash
  if (window.location.hash) {
    const hash = window.location.hash.substring(1);
    const targetFaq = document.getElementById(hash);
    if (targetFaq && targetFaq.classList.contains("faq-item")) {
      closeAllFaqs();
      targetFaq.classList.add("active");
      targetFaq.scrollIntoView({ behavior: "smooth" });
    }
  }
});
