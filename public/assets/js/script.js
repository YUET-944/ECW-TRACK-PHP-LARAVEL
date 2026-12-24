const mobileToggle = document.getElementById("mobileToggle");
const mainNav = document.getElementById("mainNav");
const siteHeader = document.querySelector(".site-header");

function updateHeaderScrollState() {
  if (siteHeader) {
    siteHeader.classList.toggle("is-scrolled", window.scrollY > 24);
  }
}

updateHeaderScrollState();
window.addEventListener("scroll", updateHeaderScrollState, { passive: true });

if (mobileToggle && mainNav) {
  mobileToggle.addEventListener("click", () => {
    const isOpen = mainNav.classList.toggle("open");
    mobileToggle.setAttribute("aria-expanded", String(isOpen));
  });
}

function addFooterCertifications() {
  const businessColumn = Array.from(
    document.querySelectorAll(".footer-col"),
  ).find((column) => {
    const heading = column.querySelector("h4");
    return heading && heading.textContent.trim() === "For Businesses";
  });
  const businessLinks = businessColumn && businessColumn.querySelector("ul");

  if (
    !businessColumn ||
    !businessLinks ||
    businessColumn.querySelector(".footer-certifications")
  ) {
    return;
  }

  const certifications = document.createElement("div");
  certifications.className = "footer-certifications";
  certifications.setAttribute("role", "group");
  certifications.setAttribute(
    "aria-label",
    "Certifications and regulatory approvals",
  );

  [
    {
      src: "/assets/images/certifications/iso.png",
      alt: "International Organization for Standardization (ISO)",
    },
    {
      src: "/assets/images/certifications/fbr.jpeg",
      alt: "Federal Board of Revenue (FBR)",
      className: "footer-certificate-landscape",
    },
    {
      src: "/assets/images/certifications/kpra.jpg",
      alt: "Khyber Pakhtunkhwa Revenue Authority (KPRA)",
      className: "footer-certificate-landscape",
    },
    {
      src: "/assets/images/certifications/pta.png",
      alt: "Pakistan Telecommunication Authority",
    },
  ].forEach(({ src, alt, className }) => {
    const image = document.createElement("img");
    image.src = src;
    image.alt = alt;
    image.loading = "lazy";
    if (className) image.className = className;
    certifications.appendChild(image);
  });

  businessLinks.insertAdjacentElement("afterend", certifications);
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", addFooterCertifications);
} else {
  addFooterCertifications();
}

function addFooterCopyright() {
  document.querySelectorAll(".site-footer").forEach((footer) => {
    if (footer.querySelector(".footer-copyright")) return;
    const copyright = document.createElement("div");
    copyright.className = "footer-copyright";
    copyright.textContent =
      "© 2026 Powered by ECW Group of Tech Companies. All Rights Reserved.";
    footer.appendChild(copyright);
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", addFooterCopyright);
} else {
  addFooterCopyright();
}

const uniqueFeatures = [
  {
    illustration: "/assets/images/illustrations/our-services-map.png",
    title: 'Our <span class="text-red">Services</span>',
    desc: "From vehicle tracking and fleet management to connected IoT solutions, ECW Track helps customers stay informed and in control. Our nationwide service network supports customers across Pakistan.",
  },
  {
    illustration: "/assets/images/illustrations/unique-pioneer.png",
    title: 'The <span class="text-red">Pioneer</span> in the Industry',
    desc: "For more than two decades, ECW Track has helped shape Pakistan’s telematics industry with dependable GPS tracking and connected-vehicle technology.",
  },
  {
    illustration: "/assets/images/illustrations/unique-security.png",
    title: 'Reliability <span class="text-red">&amp; Security</span>',
    desc: "Our dedicated monitoring and recovery teams operate around the clock, responding to over 10.5 million alarms annually with rapid dispatch and law-enforcement coordination.",
  },
  {
    illustration: "/assets/images/illustrations/unique-customized.png",
    title: 'Customized <span class="text-red">Solutions</span>',
    desc: "We have a rich heritage of providing customized solutions to a wide range of industries including Oil & Gas, Logistics, Banking, FMCG, and Telecom. Our engineering teams tailor hardware and software to maximize performance and fleet security.",
  },
];

let currentSlide = 0;
const slideNumber = document.getElementById("slideNumber");
const uniqueTitle = document.getElementById("uniqueTitle");
const uniqueDesc = document.getElementById("uniqueDesc");
const uniqueIllustration = document.getElementById("uniqueIllustration");
const uniqueContent = document.querySelector(".unique-content");
const slideProgress = document.getElementById("slideProgress");
const slideProgressTrack = document.getElementById("slideProgressTrack");
const prevSlide = document.getElementById("prevSlide");
const nextSlide = document.getElementById("nextSlide");
const uniqueSection = document.getElementById("unique");
const prefersReducedMotion = window.matchMedia(
  "(prefers-reduced-motion: reduce)",
).matches;
let uniqueSectionVisible = false;
let uniqueSectionHasFocus = false;
let uniqueAutoplayTimer = null;
let slideTransitionTimer = null;

function renderSlide(index) {
  const updateSlide = () => {
    const item = uniqueFeatures[index];
    const progress = ((index + 1) / uniqueFeatures.length) * 100;
    if (slideNumber) {
      slideNumber.textContent = String(index + 1);
      slideNumber.setAttribute(
        "aria-label",
        `Feature ${index + 1} of ${uniqueFeatures.length}`,
      );
    }
    if (uniqueTitle) uniqueTitle.innerHTML = item.title;
    if (uniqueDesc) uniqueDesc.textContent = item.desc;
    if (uniqueIllustration) uniqueIllustration.src = item.illustration;
    if (slideProgress) slideProgress.style.width = `${progress}%`;
    if (slideProgressTrack)
      slideProgressTrack.setAttribute("aria-valuenow", String(index + 1));
  };

  if (!uniqueContent) {
    updateSlide();
    return;
  }

  uniqueContent.classList.add("is-changing");
  clearTimeout(slideTransitionTimer);
  slideTransitionTimer = setTimeout(() => {
    updateSlide();
    requestAnimationFrame(() => uniqueContent.classList.remove("is-changing"));
  }, 180);
}

function stopUniqueAutoplay() {
  clearInterval(uniqueAutoplayTimer);
  uniqueAutoplayTimer = null;
}

function startUniqueAutoplay() {
  if (
    !uniqueSectionVisible ||
    uniqueSectionHasFocus ||
    prefersReducedMotion ||
    document.hidden ||
    uniqueAutoplayTimer
  ) {
    return;
  }

  uniqueAutoplayTimer = setInterval(() => {
    currentSlide = (currentSlide + 1) % uniqueFeatures.length;
    renderSlide(currentSlide);
  }, 4000);
}

function restartUniqueAutoplay() {
  stopUniqueAutoplay();
  startUniqueAutoplay();
}

if (uniqueSection) {
  if (prefersReducedMotion) {
    uniqueSection.classList.add("is-visible");
  } else {
    uniqueSection.classList.add("has-reveal");

    if ("IntersectionObserver" in window) {
      const uniqueSectionObserver = new IntersectionObserver(
        ([entry]) => {
          uniqueSectionVisible = entry.isIntersecting;
          if (uniqueSectionVisible) {
            uniqueSection.classList.add("is-visible");
            startUniqueAutoplay();
          } else {
            stopUniqueAutoplay();
          }
        },
        { threshold: 0.2 },
      );

      uniqueSectionObserver.observe(uniqueSection);
    } else {
      uniqueSectionVisible = true;
      uniqueSection.classList.add("is-visible");
      startUniqueAutoplay();
    }

    uniqueSection.addEventListener("focusin", () => {
      uniqueSectionHasFocus = true;
      stopUniqueAutoplay();
    });

    uniqueSection.addEventListener("focusout", (event) => {
      if (!uniqueSection.contains(event.relatedTarget)) {
        uniqueSectionHasFocus = false;
        startUniqueAutoplay();
      }
    });

    document.addEventListener("visibilitychange", () => {
      if (document.hidden) {
        stopUniqueAutoplay();
      } else {
        startUniqueAutoplay();
      }
    });
  }
}

if (prevSlide && nextSlide) {
  prevSlide.addEventListener("click", () => {
    currentSlide =
      (currentSlide - 1 + uniqueFeatures.length) % uniqueFeatures.length;
    renderSlide(currentSlide);
    restartUniqueAutoplay();
  });

  nextSlide.addEventListener("click", () => {
    currentSlide = (currentSlide + 1) % uniqueFeatures.length;
    renderSlide(currentSlide);
    restartUniqueAutoplay();
  });
}

const scrollRevealGroups = [
  { selector: ".vehicle-tracking-page .vt-benefit-content", direction: "up" },
  {
    selector: ".vehicle-tracking-page .vt-callout",
    direction: "up",
    stagger: true,
  },
  { selector: ".vehicle-tracking-page .vt-quote-visual", direction: "left" },
  { selector: ".vehicle-tracking-page .vt-quote-copy", direction: "right" },
  {
    selector: ".fleet-management-page .fleet-description .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".fleet-management-page .fleet-benefit-item",
    direction: "up",
    stagger: true,
  },
  {
    selector: ".fleet-management-page .vt-callout",
    direction: "up",
    stagger: true,
  },
  {
    selector: ".fleet-management-page .vt-benefit-card",
    direction: "up",
    stagger: true,
  },
  { selector: ".fleet-management-page .vt-quote-visual", direction: "left" },
  { selector: ".fleet-management-page .vt-quote-copy", direction: "right" },
  {
    selector: ".fuel-management-page .fuel-description .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".fuel-management-page .fuel-benefit-item",
    direction: "up",
    stagger: true,
  },
  {
    selector: ".fuel-management-page .fuel-features .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".fuel-management-page .vt-callout",
    direction: "up",
    stagger: true,
  },
  {
    selector: ".fuel-management-page .fuel-generator-visual",
    direction: "left",
  },
  {
    selector: ".fuel-management-page .fuel-generator-copy",
    direction: "right",
  },
  {
    selector: ".fuel-management-page .fuel-outcomes .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".fuel-management-page .vt-benefit-card",
    direction: "up",
    stagger: true,
  },
  { selector: ".fuel-management-page .vt-quote-visual", direction: "left" },
  { selector: ".fuel-management-page .vt-quote-copy", direction: "right" },
  {
    selector:
      ".vehicle-video-surveillance-page .vvs-description .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".vehicle-video-surveillance-page .vvs-benefit-item",
    direction: "up",
    stagger: true,
  },
  {
    selector:
      ".vehicle-video-surveillance-page .vvs-features .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".vehicle-video-surveillance-page .vt-callout",
    direction: "up",
    stagger: true,
  },
  {
    selector: ".vehicle-video-surveillance-page .vvs-camera-visual",
    direction: "left",
  },
  {
    selector: ".vehicle-video-surveillance-page .vvs-camera-copy",
    direction: "right",
  },
  {
    selector:
      ".vehicle-video-surveillance-page .vvs-outcomes .vt-section-heading",
    direction: "up",
  },
  {
    selector: ".vehicle-video-surveillance-page .vt-benefit-card",
    direction: "up",
    stagger: true,
  },
  {
    selector: ".vehicle-video-surveillance-page .vt-quote-visual",
    direction: "left",
  },
  {
    selector: ".vehicle-video-surveillance-page .vt-quote-copy",
    direction: "right",
  },
  { selector: ".solutions-left .section-heading", direction: "left" },
  { selector: ".solutions-left .section-subtext", direction: "left" },
  {
    selector: ".solutions-grid .solution-card",
    direction: "up",
    stagger: true,
  },
  { selector: ".solutions-right", direction: "right" },
  { selector: ".solutions-footer", direction: "up" },
  { selector: ".stats-heading", direction: "left" },
  { selector: ".stats-subtext", direction: "right" },
  { selector: ".stats-grid .stat-item", direction: "up", stagger: true },
  { selector: ".customers-section .section-heading", direction: "left" },
  { selector: ".customers-marquee", direction: "right" },
  { selector: ".app-left", direction: "left" },
  { selector: ".app-feature-card", direction: "up", stagger: true },
  { selector: ".app-right", direction: "right" },
  { selector: ".footer-brand-col", direction: "left" },
  { selector: ".footer-links-area", direction: "right" },
];

if (!prefersReducedMotion && "IntersectionObserver" in window) {
  const scrollRevealObserver = new IntersectionObserver(
    (entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-revealed");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.16, rootMargin: "0px 0px -24px 0px" },
  );

  scrollRevealGroups.forEach(({ selector, direction, stagger }) => {
    document.querySelectorAll(selector).forEach((element, index) => {
      element.classList.add("scroll-reveal", `scroll-reveal--${direction}`);
      if (stagger) {
        element.style.setProperty("--scroll-reveal-delay", `${index * 90}ms`);
      }
      scrollRevealObserver.observe(element);
    });
  });
}

const solutionCards = document.querySelectorAll(".solution-card");
const solutionPreviewImg = document.getElementById("solutionPreviewImg");

if (solutionCards.length && solutionPreviewImg) {
  let swapTimer = null;

  solutionCards.forEach((card) => {
    const activate = () => {
      const newSrc = card.getAttribute("data-img");
      const newAlt = card.getAttribute("data-alt");
      if (!newSrc) return;

      clearTimeout(swapTimer);
      solutionCards.forEach((c) => c.classList.remove("active"));
      card.classList.add("active");
      solutionCards.forEach((c) => {
        if (!(c instanceof HTMLAnchorElement)) {
          c.setAttribute("aria-pressed", String(c === card));
        }
      });

      if (solutionPreviewImg.getAttribute("src") === newSrc) {
        solutionPreviewImg.classList.remove("slide-out-right", "slide-in-left");
        return;
      }

      solutionPreviewImg.classList.toggle(
        "fuel-preview",
        newSrc.endsWith("/Fuel-Management-Solution.png"),
      );
      solutionPreviewImg.classList.add("slide-out-right");

      swapTimer = setTimeout(
        () => {
          solutionPreviewImg.src = newSrc;
          if (newAlt) solutionPreviewImg.alt = newAlt;
          solutionPreviewImg.classList.remove("slide-out-right");
          solutionPreviewImg.classList.add("slide-in-left");
          requestAnimationFrame(() => {
            requestAnimationFrame(() => {
              solutionPreviewImg.classList.remove("slide-in-left");
            });
          });
        },
        prefersReducedMotion ? 0 : 300,
      );
    };
    card.addEventListener("mouseenter", activate);
    card.addEventListener("click", activate);
    card.addEventListener("focus", activate);
    card.addEventListener("keydown", (e) => {
      if (card instanceof HTMLAnchorElement) return;
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        activate();
      }
    });
  });
}

const statsSection = document.querySelector(".stats-section");
const statValues = document.querySelectorAll(".stat-value[data-target]");
let statsAnimated = false;

function animateStats() {
  const duration = 1600;

  statValues.forEach((el) => {
    const target = parseFloat(el.getAttribute("data-target"));
    const decimals = parseInt(el.getAttribute("data-decimals") || "0", 10);
    const suffix = el.getAttribute("data-suffix") || "";
    const startTime = performance.now();

    function update(now) {
      const elapsed = now - startTime;
      const progress = Math.min(elapsed / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      const current = target * eased;

      const formatted =
        decimals > 0
          ? current.toFixed(decimals)
          : Math.floor(current).toLocaleString("en-US");

      el.textContent = formatted + suffix;

      if (progress < 1) {
        requestAnimationFrame(update);
      } else {
        const finalFormatted =
          decimals > 0
            ? target.toFixed(decimals)
            : target.toLocaleString("en-US");
        el.textContent = finalFormatted + suffix;
      }
    }

    requestAnimationFrame(update);
  });
}

if (
  statsSection &&
  statValues.length &&
  "IntersectionObserver" in window &&
  !prefersReducedMotion
) {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !statsAnimated) {
          statsAnimated = true;
          animateStats();
          observer.disconnect();
        }
      });
    },
    { threshold: 0.3 },
  );

  observer.observe(statsSection);
} else if (statValues.length) {
  statValues.forEach((el) => {
    const n = Number(el.dataset.target);
    el.textContent =
      (el.dataset.decimals
        ? n.toFixed(Number(el.dataset.decimals))
        : n.toLocaleString("en-US")) + (el.dataset.suffix || "");
  });
}

// Shared navigation: supports desktop, touch, keyboard and Escape.
const navItems = [...document.querySelectorAll(".nav-item-dropdown")];
function closeMenus(except = null) {
  navItems.forEach((item) => {
    if (item !== except) {
      item.classList.remove("is-open");
      item.classList.add("is-closed");
      item.querySelector(".nav-expand")?.setAttribute("aria-expanded", "false");
    }
  });
}
navItems.forEach((item) => {
  const toggle = item.querySelector(".nav-expand");
  toggle?.addEventListener("click", () => {
    const open = !item.classList.contains("is-open");
    closeMenus(item);
    item.classList.toggle("is-open", open);
    item.classList.toggle("is-closed", !open);
    toggle.setAttribute("aria-expanded", String(open));
  });
  item.addEventListener("mouseenter", () => {
    if (innerWidth > 960) item.classList.remove("is-closed");
  });
  item.addEventListener("mouseleave", () => {
    if (innerWidth > 960) {
      item.classList.remove("is-open", "is-closed");
      toggle?.setAttribute("aria-expanded", "false");
    }
  });
  item.addEventListener("focusin", () => {
    if (innerWidth > 960 && !item.classList.contains("is-open"))
      item.classList.remove("is-closed");
  });
});
document.addEventListener("click", (e) => {
  if (!siteHeader?.contains(e.target)) {
    closeMenus();
    mainNav?.classList.remove("open");
    mobileToggle?.setAttribute("aria-expanded", "false");
  }
});
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    closeMenus();
    if (mainNav?.classList.contains("open")) {
      mainNav.classList.remove("open");
      mobileToggle?.setAttribute("aria-expanded", "false");
      mobileToggle?.focus();
    }
  }
});
mainNav?.querySelectorAll("a").forEach((a) =>
  a.addEventListener("click", () => {
    mainNav.classList.remove("open");
    mobileToggle?.setAttribute("aria-expanded", "false");
  }),
);
window.addEventListener("resize", () => {
  if (innerWidth > 960) {
    mainNav?.classList.remove("open");
    mobileToggle?.setAttribute("aria-expanded", "false");
  }
});
// Animate individual page elements without hiding content when JS is disabled.
if (!prefersReducedMotion && "IntersectionObserver" in window) {
  const observer = new IntersectionObserver(
    (entries, obs) =>
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("is-revealed");
          obs.unobserve(e.target);
        }
      }),
    { threshold: 0.08 },
  );
  document
    .querySelectorAll(
      ".inner-site main .values-header,.inner-site main .value-card,.inner-site main .challenge-card,.inner-site main .team-card,.inner-site main .showcase-card,.inner-site main .overview-text,.inner-site main .overview-illustration-card,.inner-site main .mv-item,.inner-site main .timeline-node,.inner-site main .history-story-inner,.inner-site main .team-intro-inner,.inner-site main .industry-solution-text,.inner-site main .industry-solution-visual,.inner-site main .case-study-img,.inner-site main .case-study-content,.inner-site main .simple-cta,.inner-site main .quote-cta-grid,.inner-site main .gallery-item,.inner-site main .contact-panel",
    )
    .forEach((el, i) => {
      el.classList.add("scroll-reveal", "scroll-reveal--up");
      el.style.setProperty("--scroll-reveal-delay", `${(i % 3) * 65}ms`);
      observer.observe(el);
    });
}
// The original archives are static websites, not an authenticated tracking backend.
function showDialog(content, extraClass = "") {
  const d = document.createElement("dialog");
  d.className = "site-dialog " + extraClass;
  d.innerHTML =
    '<button class="dialog-close" aria-label="Close">×</button>' + content;
  document.body.append(d);
  d.querySelector(".dialog-close").addEventListener("click", () => d.close());
  d.addEventListener("click", (e) => {
    if (e.target === d) d.close();
  });
  d.addEventListener("close", () => d.remove());
  d.showModal();
}
const shopFeatureLabels = [
  "1- Pin point location",
  "2- Area fixing",
  "3- Over Speeding Alert",
  "4- Geo fencing",
  "5- Time & date on location",
  "6- Engine Cut-Off Relay",
  "7- Ignition on/off Alert",
  "8- Battery temper Alert",
  "9- Battery back up in device",
  "10- Anti jamming",
  "11- Location alert (24 hr)",
  "12- Transferable",
  "13- Harsh Braking Alert",
  "14- Harsh Acceleration Alert",
  "15- Fuel consumption",
  "16- Flip Alert",
  "17- Route duration",
  "18- Excess parking",
  "19- Digital Locking System.",
  "20- Round the clock vehicle monitoring",
  "21- Multiple user login",
  "22- Live Traffic Status",
  "23- Play Back Record",
  "24- Call center support",
  "25- Recovery alerts",
  "26- Live location",
  "27- Android and IOS store application",
  "28- Fence in/out Alert",
  "29- AI Integrated System",
  "30- SMS Alert",
  "31- Voice Monitoring",
  "32- SOS Special Click in the Car Dash board",
  "33- SMS Command Control",
  "34- One Dash board Multiple Vehicle Overview",
  "35- Light Sensor",
];

const shopReportLabels = [
  "1- Mileage Report",
  "2- Stay Details Report",
  "3- Daily Operations Report",
  "4- Over speeding",
  "5- Driving Behavior Report",
];

const shopProductDetails = {
  premium: {
    topNote: "Control 20 mobiles & Unlimited Web Access",
    footerNote:
      "First 1 Year Service Charges 8000 Included | Device Guarantee 01 Year | Device Warranty 05 Years",
    contact: "0319-3130323 | Service Available Nation Wide",
    excludedFeatures: [13, 14, 16, 21, 30, 31, 32, 33, 35],
    hiddenFeatures: [6],
  },
  "premium-pro": {
    topNote: "Control 20 mobiles & Unlimited Web Access",
    footerNote:
      "First 1 Year Service Charges 8000 Included | Device Guarantee 01 Year | Device Warranty 05 Years",
    contact: "0319-3130323 | Service Available Nation Wide",
    excludedFeatures: [31, 32],
  },
  "premium-plus": {
    topNote: "Control 20 mobiles & Unlimited Web Access",
    footerNote: "First 1 Year Service Charges 8000 Included",
    contact: "0319-3130323 | Service Available Nation Wide",
    excludedFeatures: [35],
  },
  dashcam: {
    footerNote: "First 1 Year Service Charges 15000 Included",
    contact: "0319-3130323 | Service Available Nation Wide",
    excludedFeatures: [],
    featureOverrides: { 35: "35- Live Surveillances" },
  },
  "rental-services": {
    rentalRates: [
      ["05 - 10 Vehicles", "PKR.1500 P/M"],
      ["10 - 15 Vehicles", "PKR.1300 P/M"],
      ["15-20 Vehicles", "PKR.1100 P/M"],
      ["20 - 50 Vehicles", "PKR.900 P/M"],
    ],
    rentalTerms: [
      "Free Installation",
      "No Yearly Charges",
      "Life Time Guarantee",
      "Free Maintenance",
      "24/7 Support",
      "Free Pilot Project For Govt & Business Clients",
    ],
  },
};

document.querySelectorAll("[data-shop-order]").forEach((button) => {
  const productName = button.dataset.productName;
  const productPrice = button.dataset.productPrice;
  const productLink = new URL(button.dataset.productLink, document.baseURI);
  const orderDetails = button.dataset.productDetails;
  const orderMessage = [
    "Hello ECW Track, I would like to order:",
    `Product: ${productName}`,
    `Price: ${productPrice}`,
    `Details: ${orderDetails}`,
    `Product link: ${productLink.href}`,
  ].join("\n");
  button.href = `https://wa.me/923193130323?text=${encodeURIComponent(orderMessage)}`;
});
document
  .querySelectorAll(".shop-product-card [data-product-details-trigger]")
  .forEach((trigger) => {
    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      const card = trigger.closest(".shop-product-card");
      if (!card) return;
      const productDetails = shopProductDetails[card.dataset.shopDetails];
      if (!productDetails)
        throw new Error(
          `Missing shop details for ${card.dataset.shopDetails || "product"}`,
        );
      const image = card.querySelector(".shop-product-image img");
      const title = card.querySelector(".shop-product-content h3");
      const productType = card.querySelector(".shop-product-type");
      const price = card.querySelector(".shop-product-price");
      const order = card.querySelector("[data-shop-order]");
      const dialog = document.createElement("dialog");
      dialog.className = "site-dialog shop-product-dialog";
      dialog.setAttribute("aria-labelledby", "shop-detail-title");

      const close = document.createElement("button");
      close.className = "dialog-close";
      close.type = "button";
      close.textContent = "×";
      close.setAttribute("aria-label", "Close product details");

      const hero = document.createElement("div");
      hero.className = "shop-detail-hero";
      const imageFrame = document.createElement("div");
      imageFrame.className = "shop-detail-image";
      const detailImage = document.createElement("img");
      detailImage.src = image.src;
      detailImage.alt = image.alt;
      imageFrame.append(detailImage);

      const info = document.createElement("div");
      info.className = "shop-detail-info";
      const heading = document.createElement("h2");
      heading.id = "shop-detail-title";
      heading.textContent = title.textContent;
      const detailPrice = document.createElement("p");
      detailPrice.className = "shop-detail-price";
      detailPrice.textContent = price.textContent;
      if (productType) {
        const type = document.createElement("span");
        type.className = "shop-product-type";
        type.textContent = productType.textContent;
        info.append(type);
      }
      info.append(heading, detailPrice);
      if (productDetails.topNote) {
        const topNote = document.createElement("p");
        topNote.className = "shop-product-top-note";
        topNote.textContent = productDetails.topNote;
        info.append(topNote);
      }
      const orderLink = document.createElement("a");
      orderLink.className = "btn btn-primary shop-now";
      orderLink.href = order.href;
      orderLink.target = "_blank";
      orderLink.rel = "noopener";
      orderLink.textContent = "Shop Now on WhatsApp";
      info.append(orderLink);
      hero.append(imageFrame, info);

      const description = document.createElement("section");
      description.className = "shop-detail-description";
      if (productDetails.rentalRates) {
        const ratesHeading = document.createElement("h3");
        ratesHeading.textContent = "Pricing Table";
        const tableWrap = document.createElement("div");
        tableWrap.className = "shop-detail-table-wrap";
        const table = document.createElement("table");
        table.className = "shop-detail-table";
        const tableHead = document.createElement("thead");
        const headingRow = document.createElement("tr");
        ["No of Vehicles", "Monthly Rent"].forEach((label) => {
          const cell = document.createElement("th");
          cell.scope = "col";
          cell.textContent = label;
          headingRow.append(cell);
        });
        tableHead.append(headingRow);
        const tableBody = document.createElement("tbody");
        productDetails.rentalRates.forEach((rate) => {
          const row = document.createElement("tr");
          rate.forEach((value) => {
            const cell = document.createElement("td");
            cell.textContent = value;
            row.append(cell);
          });
          tableBody.append(row);
        });
        table.append(tableHead, tableBody);
        tableWrap.append(table);
        const termsHeading = document.createElement("h3");
        termsHeading.textContent = "TERM & CONDITION";
        const terms = document.createElement("ul");
        terms.className = "shop-detail-feature-grid";
        productDetails.rentalTerms.forEach((term) => {
          const item = document.createElement("li");
          item.className = "shop-detail-feature is-included";
          item.textContent = term;
          terms.append(item);
        });
        description.append(ratesHeading, tableWrap, termsHeading, terms);
      } else {
        const featuresHeading = document.createElement("h3");
        featuresHeading.textContent = "Features";
        const features = document.createElement("ul");
        features.className = "shop-detail-feature-grid";
        shopFeatureLabels.forEach((label, index) => {
          const number = index + 1;
          if (productDetails.hiddenFeatures?.includes(number)) return;
          const item = document.createElement("li");
          item.className = `shop-detail-feature ${productDetails.excludedFeatures.includes(number) ? "is-excluded" : "is-included"}`;
          item.textContent = productDetails.featureOverrides?.[number] || label;
          features.append(item);
        });
        const reportsHeading = document.createElement("h3");
        reportsHeading.textContent =
          "Reports Generating In PDF By System automatically:";
        const reports = document.createElement("ul");
        reports.className = "shop-detail-report-grid";
        shopReportLabels.forEach((label) => {
          const item = document.createElement("li");
          item.className = "shop-detail-feature is-included";
          item.textContent = label;
          reports.append(item);
        });
        description.append(featuresHeading, features, reportsHeading, reports);
        const footerNote = document.createElement("p");
        footerNote.className = "shop-detail-footer-note";
        footerNote.textContent = productDetails.footerNote;
        const contact = document.createElement("p");
        contact.className = "shop-detail-contact";
        contact.textContent = productDetails.contact;
        description.append(footerNote, contact);
      }
      dialog.append(close, hero, description);
      document.body.append(dialog);
      close.addEventListener("click", () => dialog.close());
      dialog.addEventListener("click", (event) => {
        if (event.target === dialog) dialog.close();
      });
      dialog.addEventListener("close", () => dialog.remove(), { once: true });
      dialog.showModal();
    });
  });
const quoteForm = document.getElementById("quoteForm");
if (quoteForm) {
  const service = new URLSearchParams(location.search).get("service");
  if (
    service &&
    [...quoteForm.elements.service.options].some((o) => o.value === service)
  )
    quoteForm.elements.service.value = service;
  quoteForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const d = new FormData(quoteForm);
    const msg = `Hello ECW Track, I would like to request a quote.\nName: ${d.get("name")}\nContact: ${d.get("contact")}\nSolution: ${d.get("service")}\nRequirements: ${d.get("message") || "Please contact me."}`;
    if (e.submitter?.dataset.channel === "email") {
      location.href =
        "mailto:ecarefulwatchers@gmail.com?subject=" +
        encodeURIComponent("ECW Track enquiry: " + d.get("service")) +
        "&body=" +
        encodeURIComponent(msg);
    } else {
      window.open(
        "https://wa.me/923193130323?text=" + encodeURIComponent(msg),
        "_blank",
        "noopener",
      );
    }
    document.getElementById("formStatus").textContent =
      "Review and send your enquiry in your chosen app.";
  });
}
const quoteDialog = document.querySelector(".vt-quote-dialog");
document
  .querySelectorAll("[data-open-quote]")
  .forEach((button) =>
    button.addEventListener("click", () => quoteDialog?.showModal()),
  );
document
  .querySelector("[data-close-quote]")
  ?.addEventListener("click", () => quoteDialog?.close());
quoteDialog?.addEventListener("click", (event) => {
  if (event.target === quoteDialog) quoteDialog.close();
});
document.querySelectorAll("img[data-fallback]").forEach((img) => {
  const fallback = () => {
    if (img.src.endsWith(img.dataset.fallback)) return;
    img.src = img.dataset.fallback;
    img.alt = "ECW Track solution illustration";
  };
  img.addEventListener("error", fallback);
  if (img.complete && !img.naturalWidth) fallback();
});
document.querySelectorAll(".gallery-item").forEach((a) =>
  a.addEventListener("click", (e) => {
    e.preventDefault();
    const d = document.createElement("dialog");
    d.className = "site-dialog gallery-dialog";
    const close = document.createElement("button");
    close.className = "dialog-close";
    close.textContent = "×";
    close.setAttribute("aria-label", "Close");
    const h = document.createElement("h2");
    h.textContent = a.textContent.trim();
    const img = document.createElement("img");
    img.src = a.href;
    img.alt = h.textContent;
    d.append(close, h, img);
    document.body.append(d);
    close.onclick = () => d.close();
    d.addEventListener("click", (ev) => {
      if (ev.target === d) d.close();
    });
    d.addEventListener("close", () => d.remove());
    d.showModal();
  }),
);
const mediaAlbums = {
  Awards: { title: "Awards", count: 4 },
  Azadi: { title: "Azadi", count: 15 },
  Celebration: { title: "Celebration", count: 8 },
  "ECW-Meetings": { title: "ECW Meetings", count: 17 },
  "ECW-Visit": { title: "ECW Visit", count: 34 },
  "ECW-Welfare": { title: "ECW Welfare", count: 5 },
  Internee: { title: "Internee", count: 10 },
  ITCN: { title: "ITCN", count: 18 },
  "MOU-s": { title: "MOU's", count: 13 },
  "Overseas-Visit": { title: "Overseas Visit", count: 3 },
};

document.querySelectorAll(".media-album-card").forEach((button) => {
  const album = mediaAlbums[button.dataset.albumKey];
  const photoPaths = album
    ? Array.from(
        { length: album.count },
        (_, index) =>
          `/assets/images/media-gallery/${button.dataset.albumKey}/${String(index + 1).padStart(3, "0")}.jpeg`,
      )
    : [];
  button.dataset.albumTitle = album?.title || button.dataset.albumKey;
  button.dataset.albumPhotos = photoPaths.join("|");

  if (photoPaths.length) {
    const cover = button.querySelector(".media-album-cover");
    const coverImage = document.createElement("img");
    coverImage.className = "media-album-cover-image";
    coverImage.src = photoPaths[0];
    coverImage.alt = "";
    coverImage.loading = "lazy";
    cover.prepend(coverImage);
  }
  const count = button.querySelector(".media-album-count");
  count.firstChild.textContent = photoPaths.length
    ? `${photoPaths.length} photos`
    : "Photos coming soon";

  button.addEventListener("click", () => {
    const dialog = document.createElement("dialog");
    dialog.className = "media-album-dialog";
    dialog.setAttribute("aria-labelledby", "media-album-dialog-title");

    const close = document.createElement("button");
    close.className = "dialog-close";
    close.type = "button";
    close.textContent = "×";
    close.setAttribute("aria-label", "Close album");

    const title = document.createElement("h2");
    title.id = "media-album-dialog-title";
    title.textContent = button.dataset.albumTitle;
    dialog.append(close, title);

    if (photoPaths.length) {
      let currentPhotoIndex = 0;
      const viewer = document.createElement("div");
      viewer.className = "media-dialog-viewer";

      const currentImage = document.createElement("img");
      currentImage.className = "media-dialog-current-photo";
      currentImage.alt = `${button.dataset.albumTitle} photo 1`;

      const counter = document.createElement("div");
      counter.className = "media-dialog-counter";

      const previous = document.createElement("button");
      previous.className = "media-dialog-nav media-dialog-prev";
      previous.type = "button";
      previous.textContent = "‹";
      previous.setAttribute("aria-label", "Previous photo");

      const next = document.createElement("button");
      next.className = "media-dialog-nav media-dialog-next";
      next.type = "button";
      next.textContent = "›";
      next.setAttribute("aria-label", "Next photo");

      const updatePhoto = (index) => {
        currentPhotoIndex = (index + photoPaths.length) % photoPaths.length;
        currentImage.src = photoPaths[currentPhotoIndex];
        currentImage.alt = `${button.dataset.albumTitle} photo ${currentPhotoIndex + 1}`;
        counter.textContent = `${currentPhotoIndex + 1} / ${photoPaths.length}`;
      };

      previous.addEventListener("click", () =>
        updatePhoto(currentPhotoIndex - 1),
      );
      next.addEventListener("click", () => updatePhoto(currentPhotoIndex + 1));
      currentImage.addEventListener("click", () =>
        updatePhoto(currentPhotoIndex + 1),
      );

      viewer.append(previous, currentImage, next);
      dialog.append(viewer, counter);
      updatePhoto(0);
      previous.hidden = photoPaths.length < 2;
      next.hidden = photoPaths.length < 2;

      dialog.addEventListener("keydown", (event) => {
        if (event.key === "ArrowLeft") updatePhoto(currentPhotoIndex - 1);
        if (event.key === "ArrowRight") updatePhoto(currentPhotoIndex + 1);
      });
    } else {
      const emptyState = document.createElement("p");
      emptyState.className = "media-album-empty";
      const message = document.createElement("strong");
      message.textContent = "Photos coming soon";
      emptyState.append(
        message,
        document.createTextNode(
          "Photos for this album will appear here once they are added.",
        ),
      );
      dialog.append(emptyState);
    }

    document.body.append(dialog);
    close.addEventListener("click", () => dialog.close());
    dialog.addEventListener("click", (event) => {
      if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener("close", () => dialog.remove(), { once: true });
    dialog.showModal();
    close.focus();
  });
});
