document.addEventListener("DOMContentLoaded", function () {
  // wrSettings is injected by PHP via wp_localize_script().
  // If it's missing (e.g. reminder disabled, or localize call removed), do nothing.
  if (typeof wrSettings === "undefined") {
    return;
  }

  // wrSettings.intervalMin comes from the admin as minutes.
  // JS timers (setInterval/setTimeout) work in milliseconds, so convert:
  // minutes * 60 (seconds/min) * 1000 (ms/sec).
  var intervalMs = wrSettings.intervalMin * 60 * 1000;

  // Holds a reference to the currently-shown popup element (or null if none).
  // Declared outside the functions below so they can all share/update it
  // (this is a closure — inner functions remember this outer variable).
  var popup = null;

  // Removes any popup left over from a previous interval firing,
  // so we never end up with multiple popups stacked at once.
  function removeExistingPopup() {
    if (popup) {
      popup.remove(); // take it out of the page
      popup = null; // clear our reference to it
    }
  }

  // Builds a brand new popup element using the current wrSettings values.
  function createPopup() {
    var el = document.createElement("div");

    // CSS classes control positioning (top-left, bottom-right, etc.) via style.css.
    el.className = "wr-popup wr-" + wrSettings.position;

    // Popup content: water emoji + admin's custom message + a dismiss button.
    el.innerHTML =
      "💧 " +
      wrSettings.message +
      '<button class="wr-popup-close" aria-label="Dismiss">&times;</button>';

    // Actually insert the element into the page (nothing is visible until this line).
    document.body.appendChild(el);

    // Wire up the dismiss (×) button, scoped to search only within this popup.
    el.querySelector(".wr-popup-close").addEventListener("click", function () {
      el.classList.remove("wr-visible"); // triggers the CSS fade-out transition
      setTimeout(function () {
        el.remove(); // actually delete it once the fade-out finishes
      }, 300); // must match the transition duration in style.css
    });

    return el;
  }

  // Orchestrates showing a fresh reminder: clear the old one, build a new one,
  // then fade it in.
  function showReminder() {
    removeExistingPopup(); // clear out any leftover popup first
    popup = createPopup();

    // Small delay before adding "wr-visible" so the browser registers the
    // starting (hidden) state first, letting the CSS transition actually animate.
    setTimeout(function () {
      popup.classList.add("wr-visible");
    }, 50);
  }

  // Fire showReminder() repeatedly, forever, every intervalMs milliseconds,
  // for as long as this page stays open. (First fire happens after one full
  // interval, not immediately on page load.)
  setInterval(showReminder, intervalMs);
});
