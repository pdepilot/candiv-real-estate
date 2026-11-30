      </div><!-- /.admin-content -->

      <!-- ADMIN FOOTER -->
      <footer class="admin-footer">
        <p class="mb-0">
          &copy; <?= date('Y') ?> CANDIV Real Estate & Investment — Administration Portal.
        </p>
        <ul>
          <li><a href="../index" target="_blank">Public site</a></li>
          <li><a href="../properties" target="_blank">Properties</a></li>
          <li><a href="../services" target="_blank">Services</a></li>
          <li><a href="../contact" target="_blank">Support</a></li>
          <li><a href="../privacy-policy" target="_blank">Privacy</a></li>
          <li><a href="../terms" target="_blank">Terms</a></li>
        </ul>
      </footer>

    </div><!-- /.admin-main -->
  </div><!-- /.dash-shell -->

  <!-- LOGOUT MODAL -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
        <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
          <h5 class="modal-title" id="logoutModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);display:flex;align-items:center;gap:8px;">
            <i class="bi bi-box-arrow-right" style="color:var(--gold);"></i> Sign out
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="padding:22px;font-size:14px;color:var(--ink-soft);line-height:1.6;">
          <p class="mb-3">Are you sure you want to end your administrative session for <strong>CANDIV Real Estate</strong>?</p>
          <div class="info-note" style="background:var(--cream-soft);border:1px solid var(--hairline);padding:12px;font-size:12.5px;color:var(--muted);display:flex;gap:10px;">
            <i class="bi bi-shield-lock" style="color:var(--gold);font-size:1rem;flex-shrink:0;"></i>
            <div>You will need your administrator email and password to log back into the portal.</div>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;gap:8px;">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Stay Signed In</button>
          <a href="admin-logout" class="btn btn-navy btn-sm">Confirm Sign Out</a>
        </div>
      </div>
    </div>
  </div>

  <!-- NOTIFICATIONS MODAL -->
  <div class="modal fade" id="notificationsModal" tabindex="-1" aria-labelledby="notificationsModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
        <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
          <h5 class="modal-title" id="notificationsModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);display:flex;align-items:center;gap:8px;">
            <i class="bi bi-bell-fill" style="color:var(--gold);"></i> System Notifications
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="padding:22px;">
          <div class="d-flex flex-column gap-3">
            <div class="p-3 border" style="background:var(--cream-soft);">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong style="color:var(--navy);font-size:13px;"><i class="bi bi-envelope-paper me-1 text-warning"></i> Website Enquiries</strong>
                <span class="badge bg-secondary"><?= $liveCounts['contacts'] ?> Pending</span>
              </div>
              <p class="text-muted small mb-2">New messages submitted through website enquiry and contact forms.</p>
              <a href="admin-contacts" class="btn btn-ghost btn-xs">View Enquiries &rarr;</a>
            </div>

            <div class="p-3 border" style="background:var(--cream-soft);">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong style="color:var(--navy);font-size:13px;"><i class="bi bi-calendar-check me-1 text-primary"></i> Inspection Requests</strong>
                <span class="badge bg-secondary"><?= $liveCounts['inspections'] ?> Pending</span>
              </div>
              <p class="text-muted small mb-2">Physical and virtual property inspection appointments booked by clients.</p>
              <a href="admin-inspections" class="btn btn-ghost btn-xs">View Inspections &rarr;</a>
            </div>

            <div class="p-3 border" style="background:var(--cream-soft);">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong style="color:var(--navy);font-size:13px;"><i class="bi bi-shield-check me-1 text-success"></i> System Health</strong>
                <span class="status status-confirmed">Operational</span>
              </div>
              <p class="text-muted small mb-2">MySQL database connection, upload storage and CSRF guards are verified.</p>
              <a href="property-system-check" class="btn btn-ghost btn-xs">Check Diagnostics &rarr;</a>
            </div>
          </div>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;">
          <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- HELP & SUPPORT MODAL -->
  <div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border:1px solid var(--hairline);border-radius:0;background:var(--ivory);">
        <div class="modal-header" style="border-bottom:1px solid var(--hairline-soft);padding:18px 22px;">
          <h5 class="modal-title" id="helpModalTitle" style="font-family:'Cormorant Garamond',serif;font-size:1.35rem;color:var(--navy);display:flex;align-items:center;gap:8px;">
            <i class="bi bi-question-circle-fill" style="color:var(--gold);"></i> Administrator Help
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="padding:22px;font-size:13.5px;color:var(--ink-soft);line-height:1.6;">
          <h6 style="color:var(--navy);font-family:'Cormorant Garamond',serif;font-size:1.15rem;margin-bottom:8px;">CANDIV Real Estate Management Portal</h6>
          <p class="mb-3">Use this administrative console to control all property listings, client enquiries, and scheduled site inspections across CANDIV's luxury portfolio.</p>
          <ul class="list-unstyled mb-3 d-flex flex-column gap-2 small">
            <li><i class="bi bi-check2 text-success me-2"></i><strong>Properties:</strong> Upload images, videos, pricing, plots, and toggle status.</li>
            <li><i class="bi bi-check2 text-success me-2"></i><strong>Enquiries:</strong> Review user contact requests and update follow-up statuses.</li>
            <li><i class="bi bi-check2 text-success me-2"></i><strong>Inspections:</strong> Manage inspection dates, locations, and attendee confirmations.</li>
          </ul>
        </div>
        <div class="modal-footer" style="border-top:1px solid var(--hairline-soft);padding:14px 22px;">
          <button type="button" class="btn btn-navy btn-sm" data-bs-dismiss="modal">Got it</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/admin.js"></script>
</body>
</html>

