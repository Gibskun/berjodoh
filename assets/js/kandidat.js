/* Navbar scroll + back-to-top: provided by custom.js (loaded before this file). */

function escapeHtml(s) {
  const d = document.createElement("div");
  d.textContent = s;
  return d.innerHTML;
}

function tagsHtml(items) {
  const arr = Array.isArray(items) ? items : [];
  if (!arr.length) {
    return '<span class="tag">—</span>';
  }
  return arr.map((t) => '<span class="tag">' + escapeHtml(String(t)) + "</span>").join("");
}

function buildSlide(c) {
  const rel = c.religion_code || "muslim";
  const loc = c.city_slug || "jakarta";
  const heart = c.liked ? "♥" : "♡";
  const active = c.liked ? " active" : "";
  const img = c.photo_url ? escapeHtml(c.photo_url) : "assets/images/kandidat/gambar4.jpg";
  const locLabel = c.location_label || "—";
  const name = c.display_name || "—";
  const headline = c.headline || "";
  const about = Array.isArray(c.about_tags) ? c.about_tags : [];
  return (
    '<div class="swiper-slide" data-religion="' +
    escapeHtml(rel) +
    '" data-location="' +
    escapeHtml(loc) +
    '" data-user-id="' +
    String(c.user_id) +
    '">' +
    '<div class="team-box">' +
    '<div class="team-img"><img src="' +
    img +
    '" alt=""></div>' +
    '<div class="team-text"><strong>' +
    escapeHtml(name) +
    "</strong><span>" +
    escapeHtml(headline) +
    "</span></div>" +
    '<div class="team-info">' +
    '<div class="team-meta">' +
    '<span class="location">📍 ' +
    escapeHtml(locLabel) +
    '</span>' +
    '<button type="button" class="like-btn' +
    active +
    '" data-user-id="' +
    String(c.user_id) +
    '">' +
    '<span class="heart">' +
    heart +
    "</span></button></div>" +
    '<div class="info-block"><h6>About me</h6><div class="tags">' +
    tagsHtml(about) +
    "</div></div>" +
    '<div class="info-block"><h6>I\'m looking for</h6><div class="tags">' +
    tagsHtml(c.looking_for) +
    "</div></div>" +
    '<div class="info-block"><h6>My interests</h6><div class="tags">' +
    tagsHtml(c.interests) +
    "</div></div></div></div></div>"
  );
}

function initTeamSwiperAndFilters() {
  const wrapper = document.querySelector(".mySwiperteam .swiper-wrapper");
  const noResult = document.getElementById("noResult");
  const religionFilter = document.getElementById("filterReligion");
  const locationFilter = document.getElementById("filterLocation");
  if (!wrapper || !religionFilter || !locationFilter) return;
  if (typeof Swiper === "undefined") return;

  const existing = document.querySelector(".mySwiperteam")?.swiper;
  if (existing) {
    existing.destroy(true, true);
  }

  const teamRoot = document.querySelector(".mySwiperteam");
  const pagEl = teamRoot ? teamRoot.querySelector(".swiper-pagination") : null;
  const swiper = new Swiper(".mySwiperteam", {
    slidesPerView: 1.2,
    spaceBetween: 20,
    observer: true,
    observeParents: true,
    watchOverflow: true,
    pagination: pagEl ? { el: pagEl, clickable: true } : undefined,
    breakpoints: { 768: { slidesPerView: 3, spaceBetween: 20 } },
  });

  function applyFilter() {
    const religion = religionFilter.value;
    const location = locationFilter.value;
    let visibleCount = 0;
    swiper.slides.forEach((slide) => {
      const slideReligion = slide.dataset.religion;
      const slideLocation = slide.dataset.location;
      const matchReligion = religion === "all" || slideReligion === religion;
      const matchLocation = location === "all" || slideLocation === location;
      if (matchReligion && matchLocation) {
        slide.classList.remove("swiper-slide-hidden");
        visibleCount++;
      } else {
        slide.classList.add("swiper-slide-hidden");
      }
    });
    swiper.update();
    swiper.slideTo(0);
    if (visibleCount === 0) {
      noResult.style.display = "block";
      swiper.el.style.display = "none";
    } else {
      noResult.style.display = "none";
      swiper.el.style.display = "block";
    }
  }

  religionFilter.removeEventListener("change", religionFilter._asaFilter);
  locationFilter.removeEventListener("change", locationFilter._asaFilter);
  religionFilter._asaFilter = applyFilter;
  locationFilter._asaFilter = applyFilter;
  religionFilter.addEventListener("change", applyFilter);
  locationFilter.addEventListener("change", applyFilter);
  applyFilter();
}

function runKandidatCandidates() {
  const team = document.getElementById("team");
  const unlocked = team && team.getAttribute("data-jelajahi-unlocked") === "1";
  const wrapper = document.querySelector(".mySwiperteam .swiper-wrapper");
  if (!wrapper || !window.ASAApi) {
    initTeamSwiperAndFilters();
    return;
  }
  if (!unlocked) {
    initTeamSwiperAndFilters();
    return;
  }

  window.ASAApi.candidatesList("all", "all").then(function (res) {
    if (res.ok && res.data.ok && res.data.candidates && res.data.candidates.length) {
      wrapper.querySelectorAll(".swiper-slide").forEach((el) => el.remove());
      res.data.candidates.forEach(function (c) {
        const div = document.createElement("div");
        div.innerHTML = buildSlide(c).trim();
        const slide = div.firstElementChild;
        if (slide) wrapper.appendChild(slide);
      });
    }
    initTeamSwiperAndFilters();
  }).catch(function () {
    initTeamSwiperAndFilters();
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", runKandidatCandidates);
} else {
  runKandidatCandidates();
}

document.addEventListener("click", function (e) {
  const btn = e.target.closest(".like-btn");
  if (!btn || !window.ASAApi) return;
  const uid = parseInt(btn.getAttribute("data-user-id"), 10);
  if (!uid) {
    btn.classList.toggle("active");
    const h = btn.querySelector(".heart");
    if (h) h.textContent = btn.classList.contains("active") ? "♥" : "♡";
    return;
  }
  e.preventDefault();
  window.ASAApi.getCsrfToken().then(function (csrf) {
    return window.ASAApi.likeProfile(uid, csrf);
  }).then(function (res) {
    if (res.ok && res.data && res.data.ok) {
      btn.classList.toggle("active", !!res.data.liked);
      const h = btn.querySelector(".heart");
      if (h) h.textContent = res.data.liked ? "♥" : "♡";
    }
  }).catch(function () {});
});
