// Information page tabs
document.addEventListener('DOMContentLoaded', function () {
  const tabButtons = document.querySelectorAll('.tab-btn');
  const tabBlocks = document.querySelectorAll('.tab-block');
  const customSelect = document.querySelector('.native-select');
  const selectTriggerText = document.querySelector(
    '.select-trigger .elementor-button-text',
  );

  let validMap = [];
  if (customSelect && customSelect.dataset.validMap) {
    try {
      validMap = JSON.parse(customSelect.dataset.validMap);
    } catch (e) {
      console.error('Error parsing valid map', e);
    }
  }

  function activateTabByGlobalIndex(globalIndex) {
    tabButtons.forEach((btn) => btn.classList.remove('active'));
    tabBlocks.forEach((block) => block.classList.remove('active'));

    if (tabBlocks[globalIndex]) {
      tabBlocks[globalIndex].classList.add('active');
    }

    if (tabButtons[globalIndex]) {
      tabButtons[globalIndex].classList.add('active');

      if (selectTriggerText) {
        selectTriggerText.textContent =
          tabButtons[globalIndex].textContent.trim();
      }
    }

    if (customSelect) {
      const localIndex = validMap.indexOf(globalIndex);
      if (localIndex !== -1) {
        customSelect.value = localIndex;
      }
    }
  }

  if (validMap.length > 0) {
    activateTabByGlobalIndex(validMap[0]);
  } else if (tabBlocks.length > 0) {
    activateTabByGlobalIndex(0);
  }

  if (customSelect) {
    customSelect.addEventListener('change', function () {
      const localIndex = parseInt(this.value);
      if (validMap[localIndex] !== undefined) {
        activateTabByGlobalIndex(validMap[localIndex]);
      }
    });
  }

  tabButtons.forEach((btn, globalIndex) => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();

      if (this.style.display === 'none' || this.offsetParent === null) {
        return;
      }
      activateTabByGlobalIndex(globalIndex);
    });
  });

  const rightArrowSvg =
    '<svg aria-hidden="true" class="e-font-icon-svg e-eicon-chevron-right" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg"><path d="M696 533C708 521 713 504 713 487 713 471 708 454 696 446L400 146C388 133 375 125 354 125 338 125 325 129 313 142 300 154 292 171 292 187 292 204 296 221 308 233L563 492 304 771C292 783 288 800 288 817 288 833 296 850 308 863 321 871 338 875 354 875 371 875 388 867 400 854L696 533Z"></path></svg>';

  const leftArrowSvg =
    '<svg aria-hidden="true" class="e-font-icon-svg e-eicon-chevron-left" viewBox="0 0 1000 1000" xmlns="http://www.w3.org/2000/svg"><path d="M646 125C629 125 613 133 604 142L308 442C296 454 292 471 292 487 292 504 296 521 308 533L604 854C617 867 629 875 646 875 663 875 679 871 692 858 704 846 713 829 713 812 713 796 708 779 692 767L438 487 692 225C700 217 708 204 708 187 708 171 704 154 692 142 675 129 663 125 646 125Z"></path></svg>';

  const nextButton = document.querySelector(
    '.information-slider .swiper-button.swiper-button-next',
  );
  const prevButton = document.querySelector(
    '.information-slider .swiper-button.swiper-button-prev',
  );

  if (nextButton) {
    const existingSvg = nextButton.querySelector('svg');
    if (existingSvg) {
      existingSvg.outerHTML = rightArrowSvg;
    }
  }

  if (prevButton) {
    const existingSvg = prevButton.querySelector('svg');
    if (existingSvg) {
      existingSvg.outerHTML = leftArrowSvg;
    }
  }

  const images = document.querySelectorAll('.information-text img');

  images.forEach((img) => {
    const parent = img.parentElement;
    if (parent && !parent.classList.contains('img-wrapper')) {
      parent.classList.add('img-wrapper');
    }
  });
});

// Header search
jQuery(document).ready(function ($) {
  function initSearchTriggers() {
    const $popup = $('.elementor-popup-modal');
    let $triggers;

    if ($popup.length > 0) {
      $triggers = $popup.find('.trigger-icons .elementor-icon');
    } else {
      $triggers = $('.trigger-icons .elementor-icon');
    }

    $triggers.each(function () {
      const $trigger = $(this);
      const $triggerContainer = $trigger.closest('.trigger-icons');

      if ($triggerContainer.data('search-initialized')) {
        return;
      }

      const $searchField = $triggerContainer.prev('.search-field');

      if ($searchField.length) {
        $searchField.css({
          position: 'absolute',
          top: 'calc(100% + 20px)',
          'z-index': '9999',
        });

        $triggerContainer.parent().css('position', 'relative');

        $trigger.on('click', function (e) {
          e.preventDefault();

          $('.search-field').not($searchField).hide();

          if ($searchField.is(':visible')) {
            $searchField.hide();
          } else {
            $searchField.show();
          }
        });

        $triggerContainer.data('search-initialized', true);
      }
    });
  }

  initSearchTriggers();

  let retryCount = 0;
  const maxRetries = 10;

  $(document).on('click', '.elementor-element-6888752', function () {
    retryCount = 0;

    function checkAndInit() {
      const $popup = $('.elementor-popup-modal');

      if ($popup.length > 0) {
        initSearchTriggers();

        const currentTriggers = $popup.find(
          '.trigger-icons .elementor-icon',
        ).length;

        if (currentTriggers > 0 || retryCount >= maxRetries) {
          return;
        }
      }

      retryCount++;
      if (retryCount <= maxRetries) {
        setTimeout(checkAndInit, 300);
      }
    }

    setTimeout(checkAndInit, 300);
  });

  $(document).on('click', function (e) {
    if (!$(e.target).closest('.trigger-icons, .search-field').length) {
      $('.search-field').hide();
    }
  });
});

// Short language names in the switcher
function shortenLanguageNames() {
  const selects = document.querySelectorAll('.gt_selector');
  if (selects.length === 0) return;

  selects.forEach((select) => {
    if (select.dataset.processed) return;

    Array.from(select.options).forEach((option) => {
      const text = option.textContent.trim();
      if (text === 'English') {
        option.textContent = 'EN';
      } else if (text === 'Russian') {
        option.textContent = 'RU';
      } else if (text === 'Chinese (Traditional)') {
        option.textContent = 'CH';
      } else if (text === 'Select Language') {
        option.remove();
      }
    });
  });
}

const observer = new MutationObserver(() => {
  shortenLanguageNames();
});

observer.observe(document.body, {
  childList: true,
  subtree: true,
});

shortenLanguageNames();

// Catalogue: categories, products and filters
jQuery(document).ready(function ($) {
  const $categoryWrapper = $('.category-wrapper');
  const $productsWrapper = $('.products-wrapper');
  const $filtersBlock = $('.filters-block[data-term-id]');
  const $filtersContainer = $filtersBlock.length
    ? $filtersBlock.closest('.filters-container')
    : $('.filters-container');

  if (!$categoryWrapper.length && !$productsWrapper.length) {
    return;
  }

  const termId =
    parseInt($categoryWrapper.data('term-id'), 10) ||
    parseInt($productsWrapper.data('term-id'), 10) ||
    parseInt($filtersBlock.data('term-id'), 10) ||
    0;

  if (!termId || typeof kwinsCatalog === 'undefined') {
    return;
  }

  function collectSelectedFilters() {
    const filters = {};

    $filtersBlock
      .find(
        '.elementor-icon-list-item.is-checked, .elementor-icon-list-item[data-selected="1"]',
      )
      .each(function () {
        const $item = $(this);
        const taxonomy = $item.data('taxonomy');
        const term = $item.data('term');

        if (!taxonomy || !term) {
          return;
        }

        if (!filters[taxonomy]) {
          filters[taxonomy] = [];
        }

        if (filters[taxonomy].indexOf(term) === -1) {
          filters[taxonomy].push(String(term));
        }
      });

    return filters;
  }

  function syncCheckboxState($item, isChecked) {
    $item.toggleClass('is-checked', isChecked);
    $item.attr('data-selected', isChecked ? '1' : '0');
  }

  function loadCatalog(filters) {
    $productsWrapper.addClass('is-loading');

    return $.ajax({
      url: kwinsCatalog.ajaxUrl,
      type: 'POST',
      dataType: 'json',
      data: {
        action: 'kwins_load_catalog',
        nonce: kwinsCatalog.nonce,
        term_id: termId,
        filters: JSON.stringify(filters || {}),
      },
    })
      .done(function (response) {
        if (!response || !response.success || !response.data) {
          return;
        }

        const type = response.data.type;
        const html = response.data.html || '';

        if (type === 'categories') {
          $categoryWrapper.html(html).show();
          $productsWrapper.empty().hide();
        } else {
          $categoryWrapper.empty().hide();
          $productsWrapper.html(html).show();
        }
      })
      .always(function () {
        $productsWrapper.removeClass('is-loading');
      });
  }

  $filtersBlock
    .find('.elementor-icon-list-item[data-selected="1"]')
    .addClass('is-checked');

  const filtersAnimDuration = 800;
  const filtersAnimEasing = 'cubic-bezier(0.4, 0, 0.2, 1)';
  const filtersTransitionValue =
    'height ' +
    filtersAnimDuration +
    'ms ' +
    filtersAnimEasing +
    ', opacity ' +
    filtersAnimDuration +
    'ms ' +
    filtersAnimEasing;

  if ($filtersContainer.length) {
    $filtersContainer.each(function () {
      this.style.setProperty('height', '0px', 'important');
    });
  }

  function toggleFiltersBlock() {
    if (!$filtersContainer.length || $filtersContainer.data('animating')) {
      return;
    }

    const el = $filtersContainer.get(0);
    const isOpen = $filtersContainer.hasClass('is-open');

    $filtersContainer.data('animating', true);

    if (!isOpen) {
      el.style.setProperty('transition', 'none', 'important');
      el.style.setProperty('height', 'auto', 'important');
      const targetHeight = el.scrollHeight;
      el.style.setProperty('height', '0px', 'important');
      void el.offsetHeight;

      requestAnimationFrame(function () {
        el.style.setProperty('transition', filtersTransitionValue, 'important');
        $filtersContainer.addClass('is-open');
        $('.filters-toggle').addClass('is-active');
        el.style.setProperty('height', targetHeight + 'px', 'important');

        window.setTimeout(function () {
          if ($filtersContainer.hasClass('is-open')) {
            el.style.setProperty('height', 'auto', 'important');
          }
          el.style.removeProperty('transition');
          $filtersContainer.data('animating', false);
        }, filtersAnimDuration);
      });
    } else {
      const currentHeight = el.scrollHeight;
      el.style.setProperty('transition', 'none', 'important');
      el.style.setProperty('height', currentHeight + 'px', 'important');
      void el.offsetHeight;

      requestAnimationFrame(function () {
        el.style.setProperty('transition', filtersTransitionValue, 'important');
        $filtersContainer.removeClass('is-open');
        $('.filters-toggle').removeClass('is-active');
        el.style.setProperty('height', '0px', 'important');

        window.setTimeout(function () {
          el.style.removeProperty('transition');
          $filtersContainer.data('animating', false);
        }, filtersAnimDuration);
      });
    }
  }

  $(document).on('click', '.filters-toggle', function (e) {
    e.preventDefault();
    toggleFiltersBlock();
  });

  $filtersBlock.on('click', '.elementor-icon-list-item', function (e) {
    e.preventDefault();
    const $item = $(this);
    const isChecked = !$item.hasClass('is-checked');
    syncCheckboxState($item, isChecked);
  });

  $filtersBlock.on('click', '.apply-filters a', function (e) {
    e.preventDefault();
    loadCatalog(collectSelectedFilters());
  });

  loadCatalog(collectSelectedFilters());
});

// Category accordion titles work as links
document.addEventListener(
  'click',
  function (event) {
    const summary = event.target.closest(
      '.qs-cat-accordion .e-n-accordion-item-title[data-category-url]',
    );

    if (!summary) {
      return;
    }

    event.preventDefault();
    event.stopPropagation();
    event.stopImmediatePropagation();

    window.location.assign(summary.dataset.categoryUrl);
  },
  true,
);

// Registered sign position
const CLASS_NAME = 'eco-reg';
const SKIP = /^(SCRIPT|STYLE|NOSCRIPT|TEXTAREA|INPUT|CODE|KBD|PRE)$/;

const wrapRegs = (root) => {
  const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT, {
    acceptNode: (node) => {
      const parent = node.parentElement;
      if (!parent || SKIP.test(parent.tagName)) return NodeFilter.FILTER_REJECT;
      if (parent.classList?.contains(CLASS_NAME))
        return NodeFilter.FILTER_REJECT;
      if (!node.nodeValue.includes('®')) return NodeFilter.FILTER_SKIP;
      return NodeFilter.FILTER_ACCEPT;
    },
  });

  const nodes = [];
  while (walker.nextNode()) nodes.push(walker.currentNode);

  nodes.forEach((textNode) => {
    const parts = textNode.nodeValue.split('®');
    if (parts.length < 2) return;

    const frag = document.createDocumentFragment();
    parts.forEach((part, i) => {
      if (part) frag.appendChild(document.createTextNode(part));
      if (i < parts.length - 1) {
        const span = document.createElement('span');
        span.className = CLASS_NAME;
        span.textContent = '®';
        frag.appendChild(span);
      }
    });
    textNode.parentNode.replaceChild(frag, textNode);
  });
};

const run = () => {
  wrapRegs(document.body);
};

document.addEventListener('DOMContentLoaded', () => {
  run();

  let timer = null;
  new MutationObserver(() => {
    clearTimeout(timer);
    timer = setTimeout(run, 80);
  }).observe(document.body, { childList: true, subtree: true });
});
