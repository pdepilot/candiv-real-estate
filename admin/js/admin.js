(function () {
  "use strict";

  function $(id) {
    return document.getElementById(id);
  }

  // Mobile nav toggle
  var navToggle = $("navToggleBtn");
  var floatNav = $("floatNav");
  function setNavOpen(open) {
    floatNav.classList.toggle("mobile-open", open);
    navToggle.setAttribute("aria-expanded", open ? "true" : "false");
    navToggle.setAttribute("aria-label", open ? "Close navigation" : "Open navigation");
    var icon = navToggle.querySelector("i");
    if (icon) icon.className = open ? "bi bi-x-lg" : "bi bi-list";
  }

  if (navToggle && floatNav) {
    navToggle.setAttribute("aria-expanded", "false");
    navToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      setNavOpen(!floatNav.classList.contains("mobile-open"));
    });
    document.addEventListener("click", function (e) {
      if (!floatNav.contains(e.target) && e.target !== navToggle && !navToggle.contains(e.target)) {
        setNavOpen(false);
      }
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") setNavOpen(false);
    });
    floatNav.querySelectorAll("a").forEach(function (link) {
      link.addEventListener("click", function () {
        setNavOpen(false);
      });
    });
  }

  // Password toggle
  document.querySelectorAll(".cred-toggle").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var targetId = btn.getAttribute("data-target");
      var input = $(targetId);
      if (!input) return;
      var isPassword = input.type === "password";
      input.type = isPassword ? "text" : "password";
      btn.innerHTML = isPassword ? '<i class="bi bi-eye-slash-fill"></i>' : '<i class="bi bi-eye-fill"></i>';
      btn.setAttribute("aria-pressed", isPassword ? "true" : "false");
    });
  });

  // Notifications button
  var notifBtn = $("notificationsBtn");
  if (notifBtn) {
    notifBtn.addEventListener("click", function () {
      var notifModal = $("notificationsModal");
      if (notifModal && window.bootstrap) {
        var modal = bootstrap.Modal.getOrCreateInstance(notifModal);
        modal.show();
      }
    });
  }

  // Help button
  var helpBtn = $("helpBtn");
  if (helpBtn) {
    helpBtn.addEventListener("click", function () {
      var helpModal = $("helpModal");
      if (helpModal && window.bootstrap) {
        var modal = bootstrap.Modal.getOrCreateInstance(helpModal);
        modal.show();
      } else {
        window.open("../contact.php", "_blank");
      }
    });
  }

  // Generic Client-side Table Search & Filter
  var tableSearch = $("tableSearch");
  var statusFilter = $("statusFilter");
  var typeFilter = $("typeFilter");
  var dataTable = $("dataTable");
  var itemCount = $("itemCount");

  function filterTable() {
    if (!dataTable) return;
    var rows = dataTable.querySelectorAll("tbody tr:not(.row-empty)");
    var query = (tableSearch ? tableSearch.value.trim().toLowerCase() : "");
    var statusVal = (statusFilter ? statusFilter.value.trim().toLowerCase() : "");
    var typeVal = (typeFilter ? typeFilter.value.trim().toLowerCase() : "");

    var visible = 0;
    rows.forEach(function (row) {
      var text = row.textContent.toLowerCase();
      var rowStatus = (row.getAttribute("data-status") || "").toLowerCase();
      var rowType = (row.getAttribute("data-type") || "").toLowerCase();

      var matchesQuery = !query || text.indexOf(query) !== -1;
      var matchesStatus = !statusVal || rowStatus === statusVal || text.indexOf(statusVal) !== -1;
      var matchesType = !typeVal || rowType === typeVal || text.indexOf(typeVal) !== -1;

      if (matchesQuery && matchesStatus && matchesType) {
        row.style.display = "";
        visible++;
      } else {
        row.style.display = "none";
      }
    });

    if (itemCount) {
      itemCount.textContent = String(visible);
    }

    var emptyMsg = dataTable.querySelector(".row-empty");
    if (visible === 0) {
      if (!emptyMsg) {
        var tbody = dataTable.querySelector("tbody");
        var tr = document.createElement("tr");
        tr.className = "row-empty";
        tr.innerHTML = '<td colspan="10" class="text-center py-5 text-muted"><i class="bi bi-inbox d-block fs-2 mb-2 text-warning"></i>No matching records found.</td>';
        tbody.appendChild(tr);
      } else {
        emptyMsg.style.display = "";
      }
    } else if (emptyMsg) {
      emptyMsg.style.display = "none";
    }
  }

  if (tableSearch) tableSearch.addEventListener("input", filterTable);
  if (statusFilter) statusFilter.addEventListener("change", filterTable);
  if (typeFilter) typeFilter.addEventListener("change", filterTable);

  // File upload preview in upload-property.php
  var imageInput = $("propertyImagesInput");
  var previewContainer = $("imagePreviewContainer");
  if (imageInput && previewContainer) {
    imageInput.addEventListener("change", function () {
      previewContainer.innerHTML = "";
      var files = Array.from(imageInput.files || []);
      if (!files.length) return;

      files.forEach(function (file, idx) {
        if (!file.type.startsWith("image/")) return;
        var reader = new FileReader();
        reader.onload = function (e) {
          var div = document.createElement("div");
          div.className = "position-relative d-inline-block me-2 mb-2 border p-1 bg-white";
          div.innerHTML = '<img src="' + e.target.result + '" style="width:72px;height:60px;object-fit:cover;" /><span class="badge bg-dark position-absolute bottom-0 start-0 m-1" style="font-size:9px;">' + (idx === 0 ? 'Cover' : '#' + (idx + 1)) + '</span>';
          previewContainer.appendChild(div);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  // Delete confirmation modal handler
  document.querySelectorAll("[data-confirm-delete]").forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      var itemLabel = btn.getAttribute("data-confirm-delete") || "this record";
      if (!confirm("Are you sure you want to permanently delete " + itemLabel + "?")) {
        e.preventDefault();
      }
    });
  });

  // Donut chart generator
  window.renderCandivDonut = function (donutId, totalId, legendId, slices) {
    var donut = $(donutId);
    var totalEl = $(totalId);
    var legend = $(legendId);
    if (!donut) return;

    var total = slices.reduce(function (sum, s) { return sum + s.value; }, 0);
    if (totalEl) totalEl.textContent = String(total);

    if (total === 0) {
      donut.style.background = "conic-gradient(var(--hairline) 0% 100%)";
      if (legend) legend.innerHTML = '<span class="text-muted small">No data recorded yet</span>';
      return;
    }

    var gradParts = [];
    var currentDeg = 0;
    slices.forEach(function (s) {
      var deg = (s.value / total) * 360;
      gradParts.push(s.color + " " + currentDeg + "deg " + (currentDeg + deg) + "deg");
      currentDeg += deg;
    });

    donut.style.background = "conic-gradient(" + gradParts.join(", ") + ")";

    if (legend) {
      legend.innerHTML = slices.map(function (s) {
        var pct = Math.round((s.value / total) * 100);
        return '<div class="d-flex align-items-center justify-content-between mb-2 small">' +
          '<span><i class="swatch me-2" style="display:inline-block;width:10px;height:10px;background:' + s.color + '"></i>' + s.label + '</span>' +
          '<strong>' + s.value + ' <span class="text-muted fw-normal">(' + pct + '%)</span></strong>' +
          '</div>';
      }).join("");
    }
  };

  // Monthly Bar Chart Generator
  window.renderCandivBarChart = function (chartId, labelsId, monthlyData) {
    var chart = $(chartId);
    var labelsHost = $(labelsId);
    if (!chart) return;

    var max = 1;
    monthlyData.forEach(function (m) {
      max = Math.max(max, m.properties || 0, m.inquiries || 0);
    });

    chart.innerHTML = monthlyData.map(function (m) {
      var propH = Math.max(4, Math.round(((m.properties || 0) / max) * 100));
      var inqH = Math.max(4, Math.round(((m.inquiries || 0) / max) * 100));
      return '<div class="bar-group">' +
        '<div class="bar flights" style="height:' + propH + '%;background:linear-gradient(180deg, var(--gold-soft), var(--gold));" data-tip="' + m.month + ' · ' + (m.properties || 0) + ' properties"></div>' +
        '<div class="bar hotels" style="height:' + inqH + '%;background:linear-gradient(180deg, var(--navy-soft), var(--navy-deep));" data-tip="' + m.month + ' · ' + (m.inquiries || 0) + ' inquiries"></div>' +
        '</div>';
    }).join("");

    if (labelsHost) {
      labelsHost.innerHTML = monthlyData.map(function (m) {
        return '<span>' + m.month + '</span>';
      }).join("");
    }
  };

})();

