<?= $this->extend('layouts/default') ?>

<?= $this->section('title') ?>
Massage appointments
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div id="kt_docs_fullcalendar_basic"></div>

<!-- Modal -->
<div id="appointmentModal" class="fc-modal">
    <div class="fc-modal-content">
        <h3 id="appointmentModalTitle" style="color: black">
            New Massage Appointment
        </h3>

        <?= form_open("massageAppointments", ['id' => 'appointmentForm']) ?>

        <?= $this->include("MassageAppointments/form") ?>

        </form>
    </div>
</div>


<style>
    /* =====================================================
       FULLCALENDAR DAYGRID – FINAL CLEAN VERSION
       Single dot + time, title & description below
       ===================================================== */

    /* Event container */
    .fc-daygrid-event {
        display: block !important;
        padding: 6px 8px;
        border-radius: 6px;
        font-size: 13px;
    }

    /* HIDE FullCalendar native dot */
    .fc-daygrid-event-dot,
    .fc-daygrid-event .fc-daygrid-event-dot,
    .fc-daygrid-event .fc-event-dot {
        display: none !important;
    }

    /* Main frame */
    .fc-daygrid-event .fc-event-main-frame {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    /* Row 1: DOT + TIME */
    .fc-daygrid-event .fc-event-time {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        line-height: 1;
        margin-bottom: 2px;
    }

    /* Custom dot (the ONLY dot) */
    .fc-daygrid-event .fc-event-time::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: blue;
        display: inline-block;
        flex-shrink: 0;
    }

    /* Title */
    .fc-daygrid-event .fc-event-title {
        white-space: normal;
        line-height: 1.25;
    }

    /* Description */
    .fc-daygrid-event .fc-description {
        margin-top: 2px;
        font-size: 12px;
        opacity: 0.85;
    }

    /* =====================================================
       COLORS (Metronic-like)
       ===================================================== */

    .fc-event-primary { background:#3699ff; color:#fff; }
    .fc-event-success { background:#1bc5bd; color:#fff; }
    .fc-event-info    { background:#8950fc; color:#fff; }
    .fc-event-warning { background:#ffa800; color:#fff; }
    .fc-event-danger  { background:#f64e60; color:#fff; }

    /* Hover pe zi */
    .fc-daygrid-day {
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .fc-daygrid-day:hover {
        background-color: rgba(54, 153, 255, 0.08);
    }
</style>

<style>
    /* Modal overlay */
    .fc-modal {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 9999;
        align-items: center;
        justify-content: center;
    }

    /* Modal box */
    .fc-modal-content {
        background: #fff;
        padding: 20px;
        width: 360px;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,.2);
    }

    .fc-modal-content h3 {
        margin-top: 0;
        margin-bottom: 12px;
    }

    .fc-modal-content label {
        display: block;
        margin-top: 10px;
        font-weight: 600;
    }

    .fc-modal-content input, .fc-modal-content textarea {
        width: 100%;
        padding: 6px 8px;
        margin-top: 4px;
    }

    .fc-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 15px;
    }
</style>


<script>
    const WORKING_START = "<?= esc($workingStartTime) ?>"; // ex: "10:00"
    const WORKING_END   = "<?= esc($workingEndTime) ?>";   // ex: "18:00"
    const OCCUPIED_BY_DATE = <?= json_encode($occupiedByDate) ?>;

    document.addEventListener('DOMContentLoaded', function () {

        /* =========================
           DOM Elements
           ========================= */
        const hourInput = document.getElementById('appointment_hour');
        const dateInput = document.getElementById('appointment_date');
        const list = document.getElementById('hourSuggestions');
        const timeField = document.querySelector('.time-field');
        const modal = document.getElementById('appointmentModal');
        const form  = document.getElementById('appointmentForm');

        let isListOpen = false;
        let initialHourValue = '';

        /* =========================
           HELPERS
           ========================= */
        function getAvailableHours(date) {
            const start = parseInt(WORKING_START, 10);
            const end   = parseInt(WORKING_END, 10);
            const occupied = OCCUPIED_BY_DATE[date] || [];

            const hours = [];
            for (let h = start; h <= end; h++) {
                const hour = String(h).padStart(2, '0') + ':00';
                if (!occupied.includes(hour)) {
                    hours.push(hour);
                }
            }
            return hours;
        }

        function updateHourSuggestions(filter = '') {
            const date = dateInput.value;
            if (!date) {
                closeHourSuggestions();
                return;
            }

            list.innerHTML = '';
            const availableHours = getAvailableHours(date);

            // If we have a current value that's valid, keep it in the list
            const currentValue = hourInput.value.trim();
            if (currentValue && !availableHours.includes(currentValue)) {
                availableHours.push(currentValue);
                availableHours.sort();
            }

            const filteredHours = availableHours.filter(h =>
                !filter || h.includes(filter)
            );

            filteredHours.forEach(h => {
                const li = document.createElement('li');
                li.textContent = h;
                li.dataset.value = h;

                li.addEventListener('mousedown', e => {
                    e.preventDefault();
                    hourInput.value = h;
                    closeHourSuggestions();
                });

                list.appendChild(li);
            });

            list.hidden = list.children.length === 0;
        }

        function openHourSuggestions() {
            if (!dateInput.value) {
                alert('Please select a date first');
                dateInput.focus();
                return;
            }

            updateHourSuggestions();
            list.hidden = false;
            isListOpen = true;

            // Adjust list position if needed
            const rect = timeField.getBoundingClientRect();
            const modalRect = modal.getBoundingClientRect();

            if (rect.bottom + list.scrollHeight > modalRect.bottom - 20) {
                list.style.top = 'auto';
                list.style.bottom = 'calc(100% + 6px)';
            } else {
                list.style.top = 'calc(100% + 6px)';
                list.style.bottom = 'auto';
            }
        }

        function closeHourSuggestions() {
            list.hidden = true;
            isListOpen = false;
            list.style.top = 'calc(100% + 6px)';
            list.style.bottom = 'auto';
        }

        function toggleHourSuggestions() {
            if (isListOpen) {
                closeHourSuggestions();
            } else {
                openHourSuggestions();
            }
        }

        function validateHourInput() {
            const date = dateInput.value;
            if (!date) {
                hourInput.value = '';
                return;
            }

            const hour = hourInput.value.trim();
            if (!hour) return;

            // Validate format HH:MM
            const hourRegex = /^([0-1][0-9]|2[0-3]):([0-5][0-9])$/;
            if (!hourRegex.test(hour)) {
                alert('Invalid time format. Please use HH:MM (24h format)');
                hourInput.value = '';
                return;
            }

            // Check if within working hours
            const hourNum = parseInt(hour.split(':')[0]);
            const startNum = parseInt(WORKING_START.split(':')[0]);
            const endNum = parseInt(WORKING_END.split(':')[0]);

            if (hourNum < startNum || hourNum > endNum) {
                alert(`Time must be between ${WORKING_START} and ${WORKING_END}`);
                hourInput.value = '';
                return;
            }

            // Check availability
            const availableHours = getAvailableHours(date);
            const hourFormatted = hourNum.toString().padStart(2, '0') + ':00';

            if (!availableHours.includes(hourFormatted)) {
                // Verify if the value has been modified
                if (hourFormatted !== initialHourValue) {
                    alert('This time slot is not available');
                    hourInput.value = '';
                }
            }
        }

        /* =========================
           For appointment hours
           ========================= */

        // Toggle dropdown on whole time-field click
        timeField.addEventListener('click', (e) => {
            // avoid double triggering when clicking on either the button or the input of the hour
            if (e.target === hourInput || e.target.id === 'toggleHourSuggestions') {
                return;
            }

            e.preventDefault();
            e.stopPropagation();
            toggleHourSuggestions();
        });

        // Still allow button click to toggle
        document.getElementById('toggleHourSuggestions').addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            toggleHourSuggestions();
        });

        // Filter as user types when dropdown is open
        hourInput.addEventListener('input', () => {
            if (isListOpen) {
                updateHourSuggestions(hourInput.value.trim());
            }
        });

        // Validate on blur, but with delay to allow dropdown selection
        hourInput.addEventListener('blur', () => {
            setTimeout(() => {
                if (!list.matches(':hover') && !timeField.matches(':hover')) {
                    validateHourInput();
                    closeHourSuggestions();
                }
            }, 200);
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.time-field') && isListOpen) {
                closeHourSuggestions();
            }
        });

        // Prevent closing when clicking inside dropdown
        list.addEventListener('mousedown', (e) => {
            e.stopPropagation();
        });

        // Update suggestions when date changes
        dateInput.addEventListener('change', () => {
            if (hourInput.value) {
                validateHourInput();
            }
            closeHourSuggestions();
        });

        /* =========================
           FULLCALENDAR
           ========================= */
        const calendarEl = document.getElementById('kt_docs_fullcalendar_basic');
        if (!calendarEl) return;

        const eventsFromDb = <?= json_encode(array_map(function ($a) {
            return [
                    'id' => $a->id,
                    'title' => $a->name,
                    'start' => $a->appointment_datetime,
                    'end'   => date('Y-m-d H:i:s', strtotime($a->appointment_datetime . ' +1 hour')),
                    'description' => $a->description,
                    'classNames' => ['fc-event-primary'],
            ];
        }, $massageAppointments)) ?>;

        const calendar = new FullCalendar.Calendar(calendarEl, {
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },

            initialView: 'dayGridMonth',
            initialDate: moment().format('YYYY-MM-DD'),
            selectable: true,

            slotMinTime: WORKING_START + ':00',
            slotMaxTime: WORKING_END + ':00',

            businessHours: {
                daysOfWeek: [0,1,2,3,4,5,6],
                startTime: WORKING_START,
                endTime: WORKING_END
            },

            selectConstraint: 'businessHours',
            eventConstraint: 'businessHours',

            events: eventsFromDb,

            // For displaying the description of the appointment
            eventDidMount: function(info) {
                if (info.event.extendedProps.description) {
                    const descEl = document.createElement('div');
                    descEl.className = 'fc-description';
                    descEl.innerText = info.event.extendedProps.description;

                    const titleEl = info.el.querySelector('.fc-event-title');
                    if (titleEl) {
                        titleEl.after(descEl);
                    }
                }
            },

            dateClick(info) {
                dateInput.value = info.dateStr;
                hourInput.value = '';
                initialHourValue = ''; // Reset initial value

                // If open from create new, then the title is:
                document.getElementById('appointmentModalTitle').innerText =
                    'New Massage Appointment';

                closeHourSuggestions();
                isListOpen = false;

                modal.style.display = 'flex';
                form.action = "<?= site_url('massageAppointments') ?>";
                document.getElementById('appointment_id').value = '';
            },

            eventClick(info) {
                const event = info.event;

                // If open from edit appointment, then the title is:
                document.getElementById('appointmentModalTitle').innerText =
                    'Edit Massage Appointment';

                form.action =
                    "<?= site_url('massageAppointments') ?>/" + event.id + "/update";

                document.getElementById('appointment_id').value = event.id;
                document.querySelector('[name="name"]').value = event.title;
                dateInput.value = event.startStr.substring(0, 10);

                const hh = String(event.start.getHours()).padStart(2, '0');
                const mm = String(event.start.getMinutes()).padStart(2, '0');
                hourInput.value = `${hh}:${mm}`;
                initialHourValue = `${hh}:${mm}`; // set initial value

                document.querySelector('[name="description"]').value =
                    event.extendedProps.description || '';

                modal.style.display = 'flex';
                closeHourSuggestions();
                isListOpen = false;
            }
        });

        calendar.render();

        /* =========================
           MODAL CLOSE
           ========================= */
        document.getElementById('closeModal').addEventListener('click', () => {
            // Reset to initial value before closing
            if (hourInput.value !== initialHourValue) {
                hourInput.value = initialHourValue;
            }
            modal.style.display = 'none';
            closeHourSuggestions();
            isListOpen = false;
        });

        modal.addEventListener('click', e => {
            if (e.target === modal) {
                // Reset to initial value before closing
                if (hourInput.value !== initialHourValue) {
                    hourInput.value = initialHourValue;
                }
                modal.style.display = 'none';
                closeHourSuggestions();
                isListOpen = false;
            }
        });

    });
</script>


<?= $this->endSection() ?>
