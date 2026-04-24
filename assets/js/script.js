document.addEventListener("DOMContentLoaded", () => {
  const burger = document.querySelector(".header_burger");
  const navContainer = document.querySelector(".nav_container");
  const menuLinks = document.querySelectorAll(".header_nav .menu a");
  const body = document.body;

  burger.addEventListener("click", () => {
    burger.classList.toggle("active");
    navContainer.classList.toggle("open");
    body.classList.toggle("overly");
    navContainer.classList.toggle("fullscreen_menu");
  });

  menuLinks.forEach((link) => {
    link.addEventListener("click", () => {
      burger.classList.remove("active");
      body.classList.remove("overly");
      navContainer.classList.remove("open");
      navContainer.classList.remove("fullscreen_menu");
    });
  });

  // =========================
  // Swiper
  // =========================
  const brendSwiperEl = document.querySelector(".brendSwiper");

  if (brendSwiperEl && typeof Swiper !== "undefined") {
    new Swiper(".brendSwiper", {
      slidesPerView: "auto",
      loop: true,
      spaceBetween: 0,
      centeredSlides: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      breakpoints: {
        768: {
          loop: false,
          centeredSlides: false,
          spaceBetween: 16,
        },
      },
    });
  }

  // =========================
  // Flip cards
  // (skip .product_carts — handled by delegation in products section)
  // =========================
  const fakeBtns = document.querySelectorAll(".fake_btn");

  if (fakeBtns.length) {
    fakeBtns.forEach((btn) => {
      if (btn.closest(".product_carts")) return;

      btn.addEventListener("click", function () {
        const card = this.closest(".popular_item");
        if (!card) return;

        const isFlipped = card.classList.contains("flipped");
        card.classList.toggle("flipped");

        setTimeout(() => {
          if (!isFlipped) card.classList.add("show-backface");
          else card.classList.remove("show-backface");
        }, 300);
      });
    });
  }

  // =========================
  // GSAP Horizontal Scroll
  // =========================
  if (window.gsap && window.ScrollTrigger) {
    const section = document.querySelector(".why_us");
    const track = document.querySelector(".why_us_container");

    if (section && track) {
      gsap.registerPlugin(ScrollTrigger);

      const slides = gsap.utils.toArray(".why_us_container .fly_block");
      const totalScreens = slides.length;
      if (totalScreens <= 1) return;

      const isMobile = window.innerWidth <= 768;
      const scrubValue = isMobile ? false : 1;

      const gap = parseFloat(getComputedStyle(track).gap) || 0;
      const maxX = (totalScreens - 1) * (window.innerWidth + gap);

      gsap.to(track, {
        x: -maxX,
        ease: "none",
        scrollTrigger: {
          trigger: section,
          start: "top top",
          end: () => "+=" + window.innerHeight * totalScreens,
          pin: true,
          scrub: 1,
          anticipatePin: 1,
          snap: isMobile ? false : {
            snapTo: 1 / (totalScreens - 1),
            duration: isMobile ? 0 : 0.4,
            ease: "power1.inOut",
            inertia: true,
          },
          invalidateOnRefresh: true,
        },
      });

      ScrollTrigger.refresh();
    }
  }

  // Восстанавливаем hash после ScrollTrigger — браузер сам проскроллит
  if (window.__savedHash) {
    function __restoreHash() {
      if (window.ScrollTrigger) ScrollTrigger.refresh();
      window.location.hash = window.__savedHash;
    }
    if (document.readyState === 'complete') {
      __restoreHash();
    } else {
      window.addEventListener('load', __restoreHash);
    }
  }
});

function animateNumbers(element, duration = 4000) {
  const target = +element.getAttribute("data-target");
  let start = 0;
  const startTime = performance.now();

  function update(now) {
    const elapsed = now - startTime;
    const progress = Math.min(elapsed / duration, 1);
    element.textContent = Math.floor(progress * target);
    if (progress < 1) {
      requestAnimationFrame(update);
    } else {
      element.textContent = target;
    }
  }

  requestAnimationFrame(update);
}

const numsObserver = new IntersectionObserver(
  (entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const nums = entry.target.querySelectorAll(".num_current");
        nums.forEach((el) => animateNumbers(el, 4000));
        observer.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.5 },
);

const numsBlock = document.querySelector(".nums_items");
if (numsBlock) {
  numsObserver.observe(numsBlock);
}

// Фільтр продукції + AJAX догрузка
const productSection = document.querySelector(".product_page");

if (productSection && typeof harvestPoultryAjax !== "undefined") {
  const filterBtns   = productSection.querySelectorAll(".filter_product li");
  const productsGrid = productSection.querySelector(".product_carts");
  const loadMoreBtn  = productSection.querySelector(".load-more-btn");

  if (productsGrid) {
    let currentCategory = "all";

    // Делегування для flip-карточок всередині гріду
    productsGrid.addEventListener("click", function (e) {
      const btn = e.target.closest(".fake_btn");
      if (!btn) return;
      const card = btn.closest(".popular_item");
      if (!card) return;

      const isFlipped = card.classList.contains("flipped");
      card.classList.toggle("flipped");
      setTimeout(() => {
        if (!isFlipped) card.classList.add("show-backface");
        else card.classList.remove("show-backface");
      }, 300);
    });

    function setLoading(state) {
      if (!loadMoreBtn) return;
      loadMoreBtn.disabled = state;
      loadMoreBtn.style.cursor = state ? "wait" : "";
      document.body.style.cursor = state ? "wait" : "";
    }

    function fetchProducts(page, category, replace) {
      setLoading(true);

      const formData = new FormData();
      formData.append("action", "load_more_products");
      formData.append("nonce", harvestPoultryAjax.nonce);
      formData.append("page", page);
      formData.append("per_page", loadMoreBtn ? loadMoreBtn.dataset.perPage : 9);
      formData.append("category", category);
      if (harvestPoultryAjax.lang) formData.append("lang", harvestPoultryAjax.lang);
      if (loadMoreBtn && loadMoreBtn.dataset.catOrder && category === "all") {
        formData.append("cat_order", loadMoreBtn.dataset.catOrder);
      }

      fetch(harvestPoultryAjax.url, { method: "POST", body: formData })
        .then((r) => r.json())
        .then((data) => {
          if (!data.success) return;

          if (replace) {
            productsGrid.innerHTML = data.data.html;
          } else {
            productsGrid.insertAdjacentHTML("beforeend", data.data.html);
          }

          if (loadMoreBtn) {
            loadMoreBtn.style.display = data.data.has_more ? "" : "none";
            loadMoreBtn.dataset.page = page + 1;
          }
        })
        .finally(() => setLoading(false));
    }

    // Фільтр по категорії
    filterBtns.forEach((btn) => {
      btn.addEventListener("click", function () {
        const filter = this.dataset.filter;
        if (filter === currentCategory) return;

        currentCategory = filter;
        filterBtns.forEach((b) => b.classList.remove("active"));
        this.classList.add("active");

        if (loadMoreBtn) loadMoreBtn.dataset.page = 2;
        fetchProducts(1, filter, true);
      });
    });

    // Показати більше
    if (loadMoreBtn) {
      loadMoreBtn.addEventListener("click", function () {
        fetchProducts(parseInt(this.dataset.page), currentCategory, false);
      });
    }
  }
}

// Cooperation — кастомний dropdown замість #coop-direction
if (typeof coopDirections !== 'undefined' && coopDirections.length) {
  const dirInput = document.getElementById('coop-direction');
  if (dirInput) {
    const wrap = dirInput.closest('.wpcf7-form-control-wrap') || dirInput.parentNode;

    const dropdown = document.createElement('div');
    dropdown.className = 'coop-dropdown';

    const trigger = document.createElement('div');
    trigger.className = 'coop-dropdown__trigger';
    trigger.innerHTML = `<span class="coop-dropdown__value">—</span><svg class="coop-dropdown__arrow" width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M3 6l5 5 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>`;

    const list = document.createElement('ul');
    list.className = 'coop-dropdown__list';

    coopDirections.forEach((dir) => {
      const item = document.createElement('li');
      item.className = 'coop-dropdown__item';
      item.textContent = dir;
      item.dataset.value = dir;
      list.appendChild(item);
    });

    const hiddenInput = document.createElement('input');
    hiddenInput.type = 'hidden';
    hiddenInput.name = 'direction';

    dropdown.appendChild(trigger);
    dropdown.appendChild(list);
    dropdown.appendChild(hiddenInput);

    // Замінюємо wrap — form_title вже є над ним у DOM
    wrap.replaceWith(dropdown);

    trigger.addEventListener('click', () => {
      dropdown.classList.toggle('is-open');
    });

    list.addEventListener('click', (e) => {
      const item = e.target.closest('.coop-dropdown__item');
      if (!item) return;
      hiddenInput.value = item.dataset.value;
      trigger.querySelector('.coop-dropdown__value').textContent = item.dataset.value;
      list.querySelectorAll('.coop-dropdown__item').forEach(i => i.classList.remove('is-active'));
      item.classList.add('is-active');
      dropdown.classList.remove('is-open');
    });

    document.addEventListener('click', (e) => {
      if (!dropdown.contains(e.target)) dropdown.classList.remove('is-open');
    });

    // Валідація: direction обов'язковий + ім'я без цифр
    const coopForm = dropdown.closest('.wpcf7-form');
    if (coopForm) {
      coopForm.addEventListener('submit', function (e) {
        let hasError = false;

        // direction обов'язковий
        if (!hiddenInput.value) {
          e.preventDefault();
          dropdown.classList.add('coop-dropdown--error');
          hasError = true;
        } else {
          dropdown.classList.remove('coop-dropdown--error');
        }

        // Ім'я без цифр
        const nameInput = coopForm.querySelector('input[name="your-name"]');
        if (nameInput && /\d/.test(nameInput.value)) {
          e.preventDefault();
          nameInput.setCustomValidity('Ім\'я не може містити цифри');
          nameInput.reportValidity();
          hasError = true;
        } else if (nameInput) {
          nameInput.setCustomValidity('');
        }
      });

      // Прибираємо помилку при виборі напрямку
      list.addEventListener('click', () => {
        dropdown.classList.remove('coop-dropdown--error');
      });

      // Блокуємо цифри в полі імені в реальному часі
      const nameInput = coopForm.querySelector('input[name="your-name"]');
      if (nameInput) {
        nameInput.addEventListener('input', function () {
          this.value = this.value.replace(/\d/g, '');
        });
      }
    }
  }
}

// Cooperation — підставити напрямок при кліку на кнопку
const coopDirectionBtns = document.querySelectorAll('.cooperation_item .btn_primery[data-direction]');

if (coopDirectionBtns.length) {
  coopDirectionBtns.forEach((btn) => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();

      const direction = this.dataset.direction;
      const dropdown = document.querySelector('#cooperation-form .coop-dropdown');
      if (dropdown) {
        const hiddenInput = dropdown.querySelector('input[name="direction"]');
        const valueSpan = dropdown.querySelector('.coop-dropdown__value');
        if (hiddenInput) hiddenInput.value = direction;
        if (valueSpan) valueSpan.textContent = direction;
        dropdown.querySelectorAll('.coop-dropdown__item').forEach(i => {
          i.classList.toggle('is-active', i.dataset.value === direction);
        });
      }

      const target = document.getElementById('cooperation-form');
      if (target) {
        const headerHeight = document.querySelector('header')?.offsetHeight || 0;
        const top = target.getBoundingClientRect().top + window.scrollY - headerHeight - 24;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });
}

// Фільтр магазинів
const filterBtns = document.querySelectorAll(".filter_category li");
const filterGroups = document.querySelectorAll(".filter_result_items");

if (filterBtns.length) {
  filterBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const filter = this.dataset.filter;

      filterBtns.forEach((b) => b.classList.remove("active"));
      this.classList.add("active");

      filterGroups.forEach((group) => {
        if (filter === "all") {
          group.style.display = group.dataset.region === "all" ? "grid" : "none";
        } else {
          group.style.display = group.dataset.region === filter ? "grid" : "none";
        }
      });
    });
  });
}

// Завантажити більше новин
const loadMoreNews = document.getElementById("load-more-news");
if (loadMoreNews) {
  loadMoreNews.addEventListener("click", function (e) {
    e.preventDefault();
    const btn = this;
    const nextPage = parseInt(btn.dataset.page) + 1;

    btn.textContent = "Завантаження...";
    btn.style.pointerEvents = "none";

    const formData = new URLSearchParams();
    formData.append("action", "load_more_news");
    formData.append("page", nextPage);
    formData.append("nonce", harvestPoultryAjax.news_nonce);
    if (harvestPoultryAjax.lang) formData.append("lang", harvestPoultryAjax.lang);

    fetch(harvestPoultryAjax.url, {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: formData.toString(),
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success && data.data.html) {
          document
            .getElementById("news-list")
            .insertAdjacentHTML("beforeend", data.data.html);
          btn.dataset.page = nextPage;
        }
        if (!data.data.has_more) {
          btn.remove();
        } else {
          btn.textContent = "Показати більше";
          btn.style.pointerEvents = "";
        }
      });
  });
}

document.addEventListener("click", function(e) {
  const link = e.target.closest('a[href*="#"]');
  if (!link) return;

  const hash = link.hash;
  if (!hash) return;

  const target = document.querySelector(hash);
  if (!target) return;

  e.preventDefault();

  const y = target.getBoundingClientRect().top + window.pageYOffset - 40;

  window.scrollTo({
    top: y,
    behavior: "smooth"
  });
});