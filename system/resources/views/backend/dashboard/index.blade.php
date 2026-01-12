<x-backend>
    <div class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">

            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-lg-6 col-md-6">
                    <div class="card border-0 shadow-lg rounded-4 p-3 hover-card"
                        style="background: linear-gradient(135deg, #00c6ff, #0072ff); color:white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="fw-bold mb-0">{{ $totalBerita }}</h3>
                                <p class="mb-0">Total Berita</p>
                            </div>
                            <i class="fas fa-newspaper fa-3x opacity-75"></i>
                        </div>
                        <div class="mt-3">
                            <a href="{{ url('backend/berita') }}" class="text-white fw-semibold">
                                Lihat Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-6">
                    <div class="card border-0 shadow-lg rounded-4 p-3 hover-card"
                        style="background: linear-gradient(135deg, #11998e, #38ef7d); color:white;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="fw-bold mb-0">{{ $totalAgenda }}</h3>
                                <p class="mb-0">Total Agenda</p>
                            </div>
                            <i class="fas fa-calendar-alt fa-3x opacity-75"></i>
                        </div>
                        <div class="mt-3">
                            <a href="{{ url('backend/agenda') }}" class="text-white fw-semibold">
                                Lihat Detail <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Kalender  -->
    <div class="card bg-light shadow-sm border-0">
    <div class="card-header-calender bg-success text-white position-relative">
        <!-- Tambahan nama kalender (minimal, tidak mengganggu skrip) -->
        <div class="calendar-static-name" aria-hidden="true">Kalender Agenda</div>

        <!-- elemen asli tetap persis sama -->
        <h5 id="monthYear" class="mb-0">Kalender Agenda<i class="far fa-calendar-alt me-2"></i></h5>
        <div class="calendar-nav">
            <button id="prevMonth" class="btn btn-light btn-sm me-1"><i class="fas fa-chevron-left"></i></button>
            <button id="nextMonth" class="btn btn-light btn-sm"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
    <div class="card-body">
        <div id="calendarGrid"></div>
    </div>
</div>


    <script>
        const agendaDates = @json($agendaDates);

        const calendarGrid = document.getElementById('calendarGrid');
        const monthYearLabel = document.getElementById('monthYear');

        const days = ["Min", "Sen", "Sel", "Rab", "Kam", "Jum", "Sab"];
        let currentDate = new Date();

        function renderCalendar(date) {
            calendarGrid.innerHTML = '';
            const year = date.getFullYear();
            const month = date.getMonth();

            monthYearLabel.textContent = date.toLocaleString('id-ID', {
                month: 'long',
                year: 'numeric'
            });

            // header nama hari
            days.forEach(d => {
                const dayHeader = document.createElement('div');
                dayHeader.textContent = d;
                dayHeader.classList.add('fw-bold', 'text-center', 'text-success');
                calendarGrid.appendChild(dayHeader);
            });

            const monthStart = new Date(year, month, 1);
            const monthEnd = new Date(year, month + 1, 0);
            const firstDay = monthStart.getDay();
            const totalDays = monthEnd.getDate();

            // fungsi Kosongkan slot sebelum tanggal 1
            for (let i = 0; i < firstDay; i++) {
                const emptyCell = document.createElement('div');
                calendarGrid.appendChild(emptyCell);
            }

            // Generate tanggal
            for (let day = 1; day <= totalDays; day++) {
                const cell = document.createElement('div');
                cell.textContent = day;
                cell.classList.add('text-center', 'py-2', 'rounded', 'border');

                const thisDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                const today = new Date();
                const isToday = (day === today.getDate() && month === today.getMonth() && year === today.getFullYear());
                const isAgenda = agendaDates.includes(thisDate);

                if (isToday) {
                    cell.style.background = 'linear-gradient(135deg, #00c6ff, #0072ff)';
                    cell.style.color = 'white';
                    cell.style.fontWeight = 'bold';
                } else if (isAgenda) {
                    cell.style.background = 'linear-gradient(135deg, #ff4b2b, #ff416c)';
                    cell.style.color = 'white';
                    cell.style.border = 'none';
                } else {
                    cell.style.transition = '0.3s';
                    cell.addEventListener('mouseenter', () => {
                        cell.style.background = '#e2e6ea';
                    });
                    cell.addEventListener('mouseleave', () => {
                        cell.style.background = '';
                    });
                }

                calendarGrid.appendChild(cell);
            }
        }

        document.getElementById('prevMonth').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);
        });

        document.getElementById('nextMonth').addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);
        });

        renderCalendar(currentDate);
    </script>

</x-backend>
