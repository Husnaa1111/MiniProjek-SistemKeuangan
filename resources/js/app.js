import Chart from 'chart.js/auto';

document.addEventListener('DOMContentLoaded', () => {
    // Password visibility toggles
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.setAttribute('aria-pressed', String(isHidden));
        });
    });

    // Navbar user dropdown menu
    const userMenuBtn = document.getElementById('user-menu-btn');
    const userMenuPanel = document.getElementById('user-menu-panel');
    if (userMenuBtn && userMenuPanel) {
        userMenuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            userMenuPanel.classList.toggle('hidden');
        });
        document.addEventListener('click', () => {
            userMenuPanel.classList.add('hidden');
        });
    }

    // Auto-dismiss flash toast after 4.5 seconds
    const toast = document.getElementById('flash-toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.add('opacity-0', '-translate-y-2');
            setTimeout(() => toast.remove(), 250);
        }, 4500);
    }

    // Dashboard Charts (Chart.js)
    const formatRupiah = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

    const cashflowCanvas = document.getElementById('cashflow-chart');
    if (cashflowCanvas && cashflowCanvas.dataset.chart) {
        const trend = JSON.parse(cashflowCanvas.dataset.chart);
        new Chart(cashflowCanvas, {
            type: 'bar',
            data: {
                labels: trend.labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: trend.income,
                        backgroundColor: '#086E4E',
                        borderRadius: 6,
                        maxBarThickness: 26,
                    },
                    {
                        label: 'Pengeluaran',
                        data: trend.expense,
                        backgroundColor: '#E11D48',
                        borderRadius: 6,
                        maxBarThickness: 26,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            boxWidth: 8,
                            padding: 16,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 },
                        },
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: ${formatRupiah(ctx.parsed.y)}`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false },
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                            callback: (value) => {
                                if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1).replace('.0', '') + 'jt';
                                if (value >= 1000) return 'Rp ' + (value / 1000).toFixed(0) + 'rb';
                                return 'Rp ' + value;
                            },
                        },
                    },
                },
            },
        });
    }

    const categoryCanvas = document.getElementById('category-chart');
    if (categoryCanvas && categoryCanvas.dataset.chart) {
        const categories = JSON.parse(categoryCanvas.dataset.chart);
        if (categories.length > 0) {
            new Chart(categoryCanvas, {
                type: 'doughnut',
                data: {
                    labels: categories.map((c) => c.category),
                    datasets: [
                        {
                            data: categories.map((c) => c.amount),
                            backgroundColor: ['#086E4E', '#0369A1', '#D97706', '#E11D48', '#7C3AED'],
                            borderWidth: 2,
                            borderColor: '#FFFFFF',
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const item = categories[ctx.dataIndex];
                                    return `${item.category}: ${formatRupiah(item.amount)} (${item.percentage}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }
    }

    // Transaction Detail Modal
    const detailModal = document.getElementById('detail-modal');
    const closeDetailBtns = document.querySelectorAll('[data-close-detail]');

    const openModal = (el) => {
        if (!el) return;
        el.classList.remove('hidden');
        el.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };

    const closeModal = (el) => {
        if (!el) return;
        el.classList.add('hidden');
        el.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    document.querySelectorAll('[data-open-detail]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!detailModal) return;
            const d = btn.dataset;
            document.getElementById('detail-category').textContent = d.category || '-';
            document.getElementById('detail-date').textContent = d.dateFull || '-';
            document.getElementById('detail-note').textContent = d.note || 'Tidak ada catatan tambahan.';
            document.getElementById('detail-created').textContent = d.created || '-';

            const amountEl = document.getElementById('detail-amount');
            amountEl.textContent = d.amountFormatted || 'Rp 0';

            const badgeEl = document.getElementById('detail-type-badge');
            if (d.type === 'income') {
                badgeEl.innerHTML = '↓ Pemasukan';
                badgeEl.className = 'inline-flex items-center gap-1 rounded-full bg-[#ECFDF5] px-3 py-1 text-xs font-semibold text-[#047857]';
                amountEl.className = 'text-2xl font-bold tabular-nums text-[#047857]';
            } else {
                badgeEl.innerHTML = '↑ Pengeluaran';
                badgeEl.className = 'inline-flex items-center gap-1 rounded-full bg-[#FFF1F2] px-3 py-1 text-xs font-semibold text-[#BE123C]';
                amountEl.className = 'text-2xl font-bold tabular-nums text-[#BE123C]';
            }

            const editLink = document.getElementById('detail-edit-link');
            if (editLink) editLink.href = d.editUrl || '#';

            openModal(detailModal);
        });
    });

    closeDetailBtns.forEach((btn) => btn.addEventListener('click', () => closeModal(detailModal)));

    // Delete Confirmation Modal
    const deleteModal = document.getElementById('delete-modal');
    const deleteForm = document.getElementById('delete-modal-form');

    document.querySelectorAll('[data-open-delete]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!deleteModal || !deleteForm) return;
            const d = btn.dataset;
            deleteForm.action = d.deleteUrl || '#';
            document.getElementById('delete-summary').textContent = `${d.category} (${d.amountFormatted})`;
            openModal(deleteModal);
        });
    });

    document.querySelectorAll('[data-close-delete]').forEach((btn) =>
        btn.addEventListener('click', () => closeModal(deleteModal))
    );

    // Close modals on Escape key or backdrop click
    [detailModal, deleteModal].forEach((modal) => {
        if (!modal) return;
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal(detailModal);
            closeModal(deleteModal);
        }
    });
});
