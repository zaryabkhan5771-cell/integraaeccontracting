/* INTEGRA AEC CONTRACTING — Dark Luxury interactions */
(function () {
  "use strict";

  var nav = document.querySelector(".nav");
  function onScroll() {
    if (nav) nav.classList.toggle("scrolled", window.scrollY > 30);
    var totop = document.querySelector(".totop");
    if (totop) totop.classList.toggle("show", window.scrollY > 600);
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  var toggle = document.querySelector(".nav-toggle");
  if (toggle && nav) {
    toggle.addEventListener("click", function () { nav.classList.toggle("open"); });
    document.querySelectorAll(".nav-links a").forEach(function (a) {
      a.addEventListener("click", function () { nav.classList.remove("open"); });
    });
  }

  var reveals = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window && reveals.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); }
      });
    }, { threshold: 0.14 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add("in"); });
  }

  var counters = document.querySelectorAll("[data-count]");
  function animateCount(el) {
    var target = parseFloat(el.getAttribute("data-count"));
    var dur = 1600, start = null;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.floor(eased * target) + (el.getAttribute("data-suffix") || "");
      if (p < 1) requestAnimationFrame(step);
      else el.textContent = target + (el.getAttribute("data-suffix") || "");
    }
    requestAnimationFrame(step);
  }
  if ("IntersectionObserver" in window && counters.length) {
    var co = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { animateCount(e.target); co.unobserve(e.target); }
      });
    }, { threshold: 0.5 });
    counters.forEach(function (el) { co.observe(el); });
  }

  document.querySelectorAll(".faq-q").forEach(function (q) {
    q.addEventListener("click", function () {
      var item = q.parentElement;
      var ans = item.querySelector(".faq-a");
      var isOpen = item.classList.contains("open");
      document.querySelectorAll(".faq-item").forEach(function (it) {
        it.classList.remove("open");
        var answer = it.querySelector(".faq-a");
        if (answer) answer.style.maxHeight = null;
      });
      if (!isOpen && ans) {
        item.classList.add("open");
        ans.style.maxHeight = ans.scrollHeight + "px";
      }
    });
  });

  var totop = document.querySelector(".totop");
  if (totop) totop.addEventListener("click", function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
  });

  document.querySelectorAll("[data-year]").forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });

  var form = document.getElementById("quote-form");
  if (form) {
    var required = form.querySelectorAll("[required]");
    var emailField = form.querySelector("#f-email");
    function validate() {
      var ok = true;
      required.forEach(function (f) {
        var wrap = f.closest(".field");
        if (!f.value.trim()) { wrap.classList.add("invalid"); ok = false; }
        else wrap.classList.remove("invalid");
      });
      if (emailField && emailField.value.trim() && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(emailField.value.trim())) {
        emailField.closest(".field").classList.add("invalid"); ok = false;
      } else if (emailField) emailField.closest(".field").classList.remove("invalid");
      return ok;
    }
    function value(id) { var el = form.querySelector(id); return el ? el.value.trim() : ""; }
    function enquiryText() {
      return "Assalamu Alaikum, I would like to discuss a project with INTEGRA AEC CONTRACTING.\n" +
        "Name: " + value("#f-name") + "\n" +
        "Phone: " + value("#f-phone") + "\n" +
        "Email: " + value("#f-email") + "\n" +
        "Service: " + value("#f-service") + "\n" +
        "City: " + value("#f-city") + "\n" +
        "Details: " + value("#f-msg");
    }
    function showSuccess() {
      var success = document.getElementById("formSuccess");
      if (success) success.style.display = "block";
    }
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate()) return;
      var wa = form.getAttribute("data-wa") || "923333160916";
      window.open("https://wa.me/" + wa + "?text=" + encodeURIComponent(enquiryText()), "_blank");
      showSuccess();
    });
    var emailButton = document.getElementById("send-email");
    if (emailButton) emailButton.addEventListener("click", function () {
      if (!validate()) return;
      var subject = "Project Enquiry – " + value("#f-name");
      window.location.href = "mailto:" + (form.getAttribute("data-email") || "Integraaeccontracting@gmail.com") +
        "?subject=" + encodeURIComponent(subject) + "&body=" + encodeURIComponent(enquiryText());
      showSuccess();
    });
    required.forEach(function (f) {
      f.addEventListener("input", function () { f.closest(".field").classList.remove("invalid"); });
      f.addEventListener("change", function () { f.closest(".field").classList.remove("invalid"); });
    });
    if (emailField) emailField.addEventListener("input", function () { emailField.closest(".field").classList.remove("invalid"); });
  }
})();
