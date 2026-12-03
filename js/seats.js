// Interactive seat picker: builds the grid, blocks taken seats,
// and validates that a seat is chosen before payment.
document.addEventListener('DOMContentLoaded', () => {
    const grid = document.getElementById('seat-grid');
    const input = document.getElementById('seatInput');
    if (!grid || !input) return;

    const taken = JSON.parse(grid.dataset.taken || '[]');
    const rows = ['A', 'B', 'C', 'D', 'E'];
    const perRow = 10;

    const screen = document.createElement('div');
    screen.className = 'screen-bar';
    grid.before(screen);

    grid.style.width = 'auto';
    grid.classList.remove('d-flex', 'flex-wrap');
    rows.forEach(r => {
        const row = document.createElement('div');
        row.className = 'd-flex justify-content-center';
        grid.appendChild(row);
        for (let n = 1; n <= perRow; n++) {
            const id = r + n;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'seat';
            btn.textContent = id;
            btn.setAttribute('aria-label', 'Seat ' + id);
            if (taken.includes(id)) {
                btn.classList.add('taken');
                btn.disabled = true;
            }
            btn.addEventListener('click', () => {
                grid.querySelectorAll('.seat.selected').forEach(s => s.classList.remove('selected'));
                btn.classList.add('selected');
                input.value = id;
            });
            row.appendChild(btn);
        }
    });

    input.form.addEventListener('submit', e => {
        if (!input.value) {
            e.preventDefault();
            alert('Please choose a seat first.');
        }
    });
});
