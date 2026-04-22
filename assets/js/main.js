// ============================================
// MAIN JAVASCRIPT
// ============================================

document.addEventListener("DOMContentLoaded", function () {
  // Mobile Menu Toggle
  const mobileToggle = document.querySelector(".mobile-menu-toggle");
  const mainNav = document.querySelector(".main-nav");

  if (mobileToggle) {
    mobileToggle.addEventListener("click", function () {
      mainNav.classList.toggle("active");
      const expanded = mainNav.classList.contains("active");
      mobileToggle.setAttribute("aria-expanded", expanded);
    });
  }

  // Close mobile menu when clicking a link
  const navLinks = document.querySelectorAll(".nav-link");
  navLinks.forEach((link) => {
    link.addEventListener("click", () => {
      if (mainNav.classList.contains("active")) {
        mainNav.classList.remove("active");
        mobileToggle.setAttribute("aria-expanded", "false");
      }
    });
  });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      const href = this.getAttribute("href");
      if (href !== "#") {
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({
            behavior: "smooth",
            block: "start",
          });
        }
      }
    });
  });

  // Add active class to current navigation item
  const currentLocation = window.location.pathname;
  const navItems = document.querySelectorAll(".nav-link");

  navItems.forEach((item) => {
    const linkPath = item.getAttribute("href");
    if (linkPath && currentLocation.includes(linkPath)) {
      item.classList.add("active");
    }
  });
});

// Lazy load images
document.addEventListener("DOMContentLoaded", function () {
  const images = document.querySelectorAll("img[data-src]");

  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        img.removeAttribute("data-src");
        observer.unobserve(img);
      }
    });
  });

  images.forEach((img) => imageObserver.observe(img));
});

// ============================================
// HEADER SCROLL EFFECT
// ============================================
document.addEventListener("DOMContentLoaded", function () {
  // Get elements
  const header = document.querySelector(".site-header");
  const nav = document.querySelectorAll(".nav-link");
  const logo = document.getElementById("site-logo");

  // Function to check scroll position
  function checkScroll() {
    const isScrolled = window.scrollY > 50;

    // Toggle header class
    if (isScrolled) {
      header.classList.add("scrolled");
      nav.forEach((link) => {
        link.classList.add("scrolled");
      });
      // Change to white background logo (dark logo)
      if (logo && logoWhiteUrl) {
        logo.src = logoWhiteUrl;
      }
    } else {
      header.classList.remove("scrolled");
      nav.forEach((link) => {
        link.classList.remove("scrolled");
      });
      // Change to gradient background logo (white logo)
      if (logo && logoGradientUrl) {
        logo.src = logoGradientUrl;
      }
    }
  }

  // Check scroll on page load
  checkScroll();

  // Listen for scroll events
  window.addEventListener("scroll", checkScroll);
});

// Featured Solutions Carousel - WITH SWIPE SUPPORT
document.addEventListener("DOMContentLoaded", function () {
  // Data for each solution (UPDATED with 6 solutions)
  const solutions = [
    {
      number: "01",
      title: "Point of Sale",
      description:
        "Fast, reliable checkout system that syncs inventory in real-time. Works online or offline, ensuring you never miss a sale.",
      list: [
        "Fast checkout process",
        "Offline mode support",
        "Multiple payment methods",
        "Real-time inventory sync",
      ],
      image: "pp20.jpg",
    },
    {
      number: "02",
      title: "Advanced Inventory",
      description:
        "Track stock levels, manage purchase orders, set reorder points, and get alerts before you run out of critical items.",
      list: [
        "Recipe-based inventory",
        "Low stock alerts",
        "Bulk import/export",
        "Supplier management",
      ],
      image: "sa1@2x.jpg",
    },
    {
      number: "03",
      title: "Admin Portal / Reports",
      description:
        "Get deep insights into your business with customizable reports and analytics dashboards.",
      list: [
        "Sales analytics",
        "Inventory reports",
        "Staff performance",
        "Custom report builder",
      ],
      image: "f1@2x.png",
    },
    {
      number: "04",
      title: "eCommerce / Online Ordering",
      description:
        "Launch your online store and accept orders 24/7. Seamlessly sync with your physical store inventory.",
      list: [
        "Website integration",
        "Real-time stock sync",
        "Delivery management",
        "Customer accounts",
      ],
      image: "mi1@2x.png",
    },
    {
      number: "05",
      title: "Loyalty Program",
      description:
        "Keep customers coming back with customizable rewards, points systems, and targeted promotions.",
      list: [
        "Points-based rewards",
        "Tiered membership",
        "Birthday rewards",
        "Campaign management",
      ],
      image: "bp4@2x.jpg",
    },
    {
      number: "06",
      title: "Enterprise Management System",
      description:
        "Centralize all your business operations from a single dashboard. Manage multiple branches, set user permissions, track performance metrics, and maintain consistency across your entire organization.",
      list: [
        "Multi-branch management",
        "Role-based access control",
        "Real-time performance tracking",
        "Centralized reporting",
      ],
      image: "devices@2x.png",
    },
  ];

  let currentIndex = 0;
  let autoPlayInterval;
  const autoPlayDelay = 5000; // 5 seconds

  // DOM elements
  const featuredNumber = document.getElementById("featured-number");
  const featuredTitle = document.getElementById("featured-title");
  const featuredDescription = document.getElementById("featured-description");
  const featuredList = document.getElementById("featured-list");
  const featuredImage = document.getElementById("featured-image");
  const thumbnails = document.querySelectorAll(".featured-thumb");
  const dotsContainer = document.querySelector(".featured-dots");
  const thumbPrev = document.querySelector(".thumb-prev");
  const thumbNext = document.querySelector(".thumb-next");
  const thumbTrack = document.querySelector(".featured-thumbnails-track");

  let dots = [];

  // Swipe variables
  let touchStartX = 0;
  let touchEndX = 0;
  let isSwiping = false;

  function updateMainContent(index) {
    const solution = solutions[index];
    featuredNumber.textContent = solution.number;
    featuredTitle.textContent = solution.title;
    featuredDescription.textContent = solution.description;

    // Update list
    featuredList.innerHTML = "";
    solution.list.forEach((item) => {
      const li = document.createElement("li");
      li.textContent = item;
      featuredList.appendChild(li);
    });

    // Update image - use assetUrl from PHP
    if (typeof assetUrl !== "undefined") {
      featuredImage.src = assetUrl + "img/photos/" + solution.image;
    } else {
      // Fallback relative path
      featuredImage.src = "assets/img/photos/" + solution.image;
    }

    // Update active thumbnail
    thumbnails.forEach((thumb, i) => {
      if (i === index) {
        thumb.classList.add("active");
      } else {
        thumb.classList.remove("active");
      }
    });

    // Update dots
    if (dots.length > 0) {
      dots.forEach((dot, i) => {
        if (i === index) {
          dot.classList.add("active");
        } else {
          dot.classList.remove("active");
        }
      });
    }
  }

  function goToIndex(index) {
    if (index < 0) index = 0;
    if (index >= solutions.length) index = solutions.length - 1;
    currentIndex = index;
    updateMainContent(currentIndex);

    // Scroll thumbnail into view on mobile/tablet
    if (window.innerWidth <= 992 && thumbnails[currentIndex]) {
      thumbnails[currentIndex].scrollIntoView({
        behavior: "smooth",
        block: "nearest",
        inline: "center",
      });
    }
  }

  function nextSlide() {
    if (currentIndex < solutions.length - 1) {
      goToIndex(currentIndex + 1);
    } else {
      goToIndex(0); // Loop back to first
    }
  }

  function prevSlide() {
    if (currentIndex > 0) {
      goToIndex(currentIndex - 1);
    } else {
      goToIndex(solutions.length - 1); // Loop to last
    }
  }

  function startAutoPlay() {
    stopAutoPlay();
    autoPlayInterval = setInterval(nextSlide, autoPlayDelay);
  }

  function stopAutoPlay() {
    if (autoPlayInterval) {
      clearInterval(autoPlayInterval);
      autoPlayInterval = null;
    }
  }

  function resetAutoPlay() {
    stopAutoPlay();
    startAutoPlay();
  }

  // Create dots for mobile
  function createDots() {
    if (!dotsContainer) return;
    dotsContainer.innerHTML = "";
    dots = [];

    for (let i = 0; i < solutions.length; i++) {
      const dot = document.createElement("span");
      dot.classList.add("dot");
      if (i === currentIndex) {
        dot.classList.add("active");
      }
      dot.addEventListener("click", function () {
        goToIndex(i);
        resetAutoPlay();
      });
      dotsContainer.appendChild(dot);
      dots.push(dot);
    }
  }

  // ========== SWIPE FUNCTIONALITY ON MAIN CARD ==========
  function setupMainCardSwipe() {
    const mainCard = document.querySelector(".featured-main");
    if (!mainCard) return;

    let mainCardStartX = 0;
    let mainCardEndX = 0;
    let isSwipingMain = false;

    mainCard.addEventListener(
      "touchstart",
      function (e) {
        mainCardStartX = e.touches[0].clientX;
        isSwipingMain = true;
        stopAutoPlay();
      },
      { passive: true },
    );

    mainCard.addEventListener(
      "touchmove",
      function (e) {
        if (!isSwipingMain) return;
        const diffX = Math.abs(e.touches[0].clientX - mainCardStartX);
        if (diffX > 10) {
          e.preventDefault();
        }
      },
      { passive: false },
    );

    mainCard.addEventListener("touchend", function (e) {
      if (!isSwipingMain) return;

      mainCardEndX = e.changedTouches[0].clientX;
      const swipeDistance = mainCardEndX - mainCardStartX;
      const minSwipeDistance = 50;

      if (Math.abs(swipeDistance) > minSwipeDistance) {
        if (swipeDistance > 0) {
          prevSlide();
        } else {
          nextSlide();
        }
        resetAutoPlay();
      } else {
        startAutoPlay();
      }

      isSwipingMain = false;
      mainCardStartX = 0;
      mainCardEndX = 0;
    });
  }

  // Thumbnail click handlers
  thumbnails.forEach((thumb, index) => {
    thumb.addEventListener("click", function () {
      goToIndex(index);
      resetAutoPlay();
    });
  });

  // Previous/Next buttons
  if (thumbPrev) {
    thumbPrev.addEventListener("click", function () {
      prevSlide();
      resetAutoPlay();
    });
  }

  if (thumbNext) {
    thumbNext.addEventListener("click", function () {
      nextSlide();
      resetAutoPlay();
    });
  }

  // Pause auto-play on hover (desktop only)
  const featuredMain = document.querySelector(".featured-main");
  if (featuredMain) {
    featuredMain.addEventListener("mouseenter", stopAutoPlay);
    featuredMain.addEventListener("mouseleave", startAutoPlay);
  }

  // Handle window resize
  let resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      if (window.innerWidth <= 768) {
        createDots();
      }
    }, 250);
  });

  // Initialize
  createDots();
  goToIndex(0);
  startAutoPlay();

  // Initialize swipe on main card (for mobile when thumbnails are hidden)
  setupMainCardSwipe();
});

// Add this to your DOMContentLoaded function
function setupMainCardSwipe() {
  const mainCard = document.querySelector(".featured-main");
  if (!mainCard) return;

  let mainCardStartX = 0;
  let mainCardEndX = 0;
  let isSwipingMain = false;

  mainCard.addEventListener(
    "touchstart",
    (e) => {
      mainCardStartX = e.touches[0].clientX;
      isSwipingMain = true;
      stopAutoPlay();
    },
    { passive: true },
  );

  mainCard.addEventListener(
    "touchmove",
    (e) => {
      if (!isSwipingMain) return;
      const diffX = Math.abs(e.touches[0].clientX - mainCardStartX);
      if (diffX > 10) {
        e.preventDefault();
      }
    },
    { passive: false },
  );

  mainCard.addEventListener("touchend", (e) => {
    if (!isSwipingMain) return;

    mainCardEndX = e.changedTouches[0].clientX;
    const swipeDistance = mainCardEndX - mainCardStartX;
    const minSwipeDistance = 50;

    if (Math.abs(swipeDistance) > minSwipeDistance) {
      if (swipeDistance > 0) {
        prevSlide();
      } else {
        nextSlide();
      }
      resetAutoPlay();
    } else {
      startAutoPlay();
    }

    isSwipingMain = false;
  });
}

// Call this after your other initializations
setupMainCardSwipe();
