    <!-- begin::Staffee Footer -->
    <footer class="footer-wrapper">
      <div class="container-fluid px-lg-4">
        <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
          <p class="mb-0">&copy; <span class="currentYear">{{ date('Y') }}</span> <strong>Staffee</strong>. Workforce Management Platform.</p>
          <ul class="d-flex list-inline mb-0 gap-3 flex-wrap justify-content-center">
            <li><a class="text-decoration-none text-muted" href="{{ route('dashboard') }}">Dashboard</a></li>
            <li><a class="text-decoration-none text-muted" href="{{ route('staff.ess.index') }}">ESS Portal</a></li>
            <li><a class="text-decoration-none text-muted" href="{{ route('people.directory') }}">People</a></li>
            <li><a class="text-decoration-none text-muted" href="{{ route('jobs.index') }}">Careers</a></li>
          </ul>
        </div>
      </div>
    </footer>
    <!-- end::Staffee Footer -->
