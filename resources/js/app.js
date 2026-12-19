import Chart from 'chart.js/auto';

const THEME_STORAGE_KEY = 'sakukampus-theme';
const chartInstances = { cashflow: null, category: null };
const formatRupiah = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

const cssVar = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initPasswordToggles();
    initUserMenu();
    initToast();
    initCharts();
    initModals();
    initCommandPalette();
    initCounters();
    initDemoCredentialCopy();
    initLoadingButtons();
});

/* ------------------------------ Theme ------------------------------ */

function initTheme() {
    const applyToggleState = () => {
        const theme = document.documentElement.dataset.theme || 'light';
        document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
            button.setAttribute('aria-pressed', String(theme === 'dark'));
            button.setAttribute('aria-label', theme === 'dark' ? 'Gunakan tema terang' : 'Gunakan tema gelap');
            button.querySelectorAll('[data-theme-icon]').forEach((icon) => {
                const showSun = theme === 'dark';
                icon.classList.toggle('hidden', icon.dataset.themeIcon !== (showSun ? 'sun' : 'moon'));
            });
        });
    };

    applyToggleState();
    refreshChartTheme();

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
            document.documentElement.dataset.theme = nextTheme;
            localStorage.setItem(THEME_STORAGE_KEY, nextTheme);

            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', nextTheme === 'dark' ? '#07130f' : '#f5f8f6');
            }

            applyToggleState();
            refreshChartTheme();
        });
    });
}

/* -------------------------- Form controls -------------------------- */

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.togglePassword);
            if (!input) {
                return;
            }

            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-pressed', String(isHidden));
        });
    });
}

function initDemoCredentialCopy() {
    const button = document.getElementById('fill-demo-btn');
    if (!button) {
        return;
    }

    button.addEventListener('click', async () => {
        const email = document.getElementById('email');
        const password = document.getElementById('password');

        if (email) {
            email.value = 'mahasiswa@kampus.ac.id';
        }
        if (password) {
            password.value = 'password123';
        }

        try {
            await navigator.clipboard.writeText('mahasiswa@kampus.ac.id / password123');
            const original = button.textContent;
            button.textContent = 'Tersalin ✓';
            setTimeout(() => {
                button.textContent = original;
            }, 1600);
        } catch {
            button.focus();
        }
    });
}

/* ----------------------------- User menu ---------------------------- */

function initUserMenu() {
    const button = document.getElementById('user-menu-btn');
    const panel = document.getElementById('user-menu-panel');
    if (!button || !panel) {
        return;
    }

    const close = () => {
        panel.classList.add('hidden');
        button.setAttribute('aria-expanded', 'false');
    };

    button.addEventListener('click', (event) => {
        event.stopPropagation();
        const willOpen = panel.classList.contains('hidden');
        panel.classList.toggle('hidden', !willOpen);
        button.setAttribute('aria-expanded', String(willOpen));
    });

    document.addEventListener('click', (event) => {
        if (!panel.contains(event.target) && !button.contains(event.target)) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
        }
    });
}

/* ------------------------------- Toast ------------------------------ */

function initToast() {
    const toast = document.getElementById('flash-toast');
    if (!toast) {
        return;
    }

    const dismiss = () => {
        toast.classList.add('opacity-0', '-translate-y-2');
        setTimeout(() => toast.remove(), 250);
    };

    toast.querySelector('[data-toast-close]')?.addEventListener('click', dismiss);
    setTimeout(dismiss, 5000);
}

/* ------------------------------- Charts ----------------------------- */

function chartTheme() {
    return {
        grid: cssVar('--chart-grid') || '#eaf0ed',
        text: cssVar('--chart-text') || '#7c8d86',
        surface: cssVar('--app-surface') || '#ffffff',
    };
}

function initCharts() {
    const cashflowCanvas = document.getElementById('cashflow-chart');
    if (cashflowCanvas?.dataset.chart) {
        const trend = JSON.parse(cashflowCanvas.dataset.chart);
        const theme = chartTheme();

        chartInstances.cashflow = new Chart(cashflowCanvas, {
            type: 'bar',
            data: {
                labels: trend.labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: trend.income,
                        backgroundColor: cssVar('--app-success') || '#0f8a63',
                        borderRadius: 7,
                        borderSkipped: false,
                        maxBarThickness: 24,
                    },
                    {
                        label: 'Pengeluaran',
                        data: trend.expense,
                        backgroundColor: cssVar('--app-danger') || '#d53f5a',
                        borderRadius: 7,
                        borderSkipped: false,
                        maxBarThickness: 24,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 800, easing: 'easeOutQuart' },
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            boxWidth: 8,
                            padding: 18,
                            color: theme.text,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                        },
                    },
                    tooltip: {
                        backgroundColor: theme.surface,
                        titleColor: cssVar('--app-ink') || '#0c1f1a',
                        bodyColor: cssVar('--app-ink') || '#0c1f1a',
                        borderColor: cssVar('--app-line') || '#e3ebe7',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: true,
                        callbacks: {
                            label: (context) => ` ${context.dataset.label}: ${formatRupiah(context.parsed.y)}`,
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        border: { display: false },
                        ticks: { color: theme.text, font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 } },
                    },
                    y: {
                        beginAtZero: true,
                        border: { display: false, dash: [4, 4] },
                        grid: { color: theme.grid, drawTicks: false },
                        ticks: {
                            color: theme.text,
                            padding: 10,
                            maxTicksLimit: 5,
                            font: { family: "'Plus Jakarta Sans', sans-serif", size: 10 },
                            callback: (value) => {
                                if (value >= 1000000000) return `${(value / 1000000000).toFixed(1)}M`;
                                if (value >= 1000000) return `${(value / 1000000).toFixed(1)}jt`;
                                if (value >= 1000) return `${Math.round(value / 1000)}rb`;
                                return String(value);
                            },
                        },
                    },
                },
            },
        });
    }

    const categoryCanvas = document.getElementById('category-chart');
    if (categoryCanvas?.dataset.chart) {
        const categories = JSON.parse(categoryCanvas.dataset.chart);
        if (categories.length > 0) {
            const palette = [
                cssVar('--app-success') || '#0f8a63',
                cssVar('--app-info') || '#2f74b5',
                cssVar('--app-warning') || '#c47a12',
                cssVar('--app-danger') || '#d53f5a',
                cssVar('--app-brand') || '#0b7a5b',
            ];

            chartInstances.category = new Chart(categoryCanvas, {
                type: 'doughnut',
                data: {
                    labels: categories.map((item) => item.category),
                    datasets: [
                        {
                            data: categories.map((item) => item.amount),
                            backgroundColor: palette,
                            borderColor: cssVar('--app-surface') || '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    animation: { animateScale: true, duration: 800 },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: cssVar('--app-surface') || '#ffffff',
                            titleColor: cssVar('--app-ink') || '#0c1f1a',
                            bodyColor: cssVar('--app-ink') || '#0c1f1a',
                            borderColor: cssVar('--app-line') || '#e3ebe7',
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: (context) => {
                                    const item = categories[context.dataIndex];
                                    return ` ${item.category}: ${formatRupiah(item.amount)} (${item.percentage}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }
    }
}

function refreshChartTheme() {
    const theme = chartTheme();

    if (chartInstances.cashflow) {
        const chart = chartInstances.cashflow;
        chart.options.plugins.legend.labels.color = theme.text;
        chart.options.plugins.tooltip.backgroundColor = theme.surface;
        chart.options.plugins.tooltip.titleColor = cssVar('--app-ink');
        chart.options.plugins.tooltip.bodyColor = cssVar('--app-ink');
        chart.options.plugins.tooltip.borderColor = cssVar('--app-line');
        chart.options.scales.x.ticks.color = theme.text;
        chart.options.scales.y.ticks.color = theme.text;
        chart.options.scales.y.grid.color = theme.grid;
        chart.data.datasets[0].backgroundColor = cssVar('--app-success');
        chart.data.datasets[1].backgroundColor = cssVar('--app-danger');
        chart.update('none');
    }

    if (chartInstances.category) {
        const chart = chartInstances.category;
        chart.data.datasets[0].borderColor = theme.surface;
        chart.data.datasets[0].backgroundColor = [
            cssVar('--app-success'),
            cssVar('--app-info'),
            cssVar('--app-warning'),
            cssVar('--app-danger'),
            cssVar('--app-brand'),
        ];
        chart.options.plugins.tooltip.backgroundColor = theme.surface;
        chart.options.plugins.tooltip.titleColor = cssVar('--app-ink');
        chart.options.plugins.tooltip.bodyColor = cssVar('--app-ink');
        chart.options.plugins.tooltip.borderColor = cssVar('--app-line');
        chart.update('none');
    }
}

/* ------------------------------- Modals ----------------------------- */

const openModal = (element) => {
    if (!element) {
        return;
    }
    element.classList.remove('hidden');
    element.removeAttribute('aria-hidden');
    document.body.classList.add('overflow-hidden');
    requestAnimationFrame(() => element.classList.add('is-open'));

    const focusable = element.querySelector('input, button, a[href]');
    focusable?.focus({ preventScroll: true });
};

const closeModal = (element) => {
    if (!element || element.classList.contains('hidden')) {
        return;
    }
    element.classList.remove('is-open');
    element.setAttribute('aria-hidden', 'true');
    setTimeout(() => {
        element.classList.add('hidden');
        if (!document.querySelector('.modal-backdrop:not(.hidden)')) {
            document.body.classList.remove('overflow-hidden');
        }
    }, 180);
};

function initModals() {
    const detailModal = document.getElementById('detail-modal');
    const deleteModal = document.getElementById('delete-modal');

    document.querySelectorAll('[data-open-detail]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!detailModal) {
                return;
            }

            const data = button.dataset;
            setText('detail-category', data.category || '-');
            setText('detail-date', data.dateFull || '-');
            setText('detail-note', data.note || 'Tidak ada catatan tambahan.');
            setText('detail-created', data.created || '-');
            setText('detail-amount', data.amountFormatted || 'Rp 0');

            const badge = document.getElementById('detail-type-badge');
            const amount = document.getElementById('detail-amount');
            if (data.type === 'income') {
                badge.textContent = '↓ Pemasukan';
                badge.className = 'badge badge-success';
                amount.className = 'text-3xl font-extrabold tabular-nums text-success';
            } else {
                badge.textContent = '↑ Pengeluaran';
                badge.className = 'badge badge-danger';
                amount.className = 'text-3xl font-extrabold tabular-nums text-danger';
            }

            const editLink = document.getElementById('detail-edit-link');
            if (editLink) {
                editLink.href = data.editUrl || '#';
            }

            openModal(detailModal);
        });
    });

    document.querySelectorAll('[data-open-delete]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = document.getElementById('delete-modal-form');
            if (!deleteModal || !form) {
                return;
            }

            form.action = button.dataset.deleteUrl || '#';
            setText('delete-summary', `${button.dataset.category} (${button.dataset.amountFormatted})`);
            openModal(deleteModal);
        });
    });

    [detailModal, deleteModal].forEach((modal) => {
        if (!modal) {
            return;
        }

        modal.querySelectorAll('[data-close-modal]').forEach((button) => {
            button.addEventListener('click', () => closeModal(modal));
        });

        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }
        closeModal(detailModal);
        closeModal(deleteModal);
        closeModal(document.getElementById('command-palette'));
    });
}

function setText(id, value) {
    const element = document.getElementById(id);
    if (element) {
        element.textContent = value;
    }
}

function initLoadingButtons() {
    document.querySelectorAll('[data-loading-text] form, form[data-loading-text]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (!submitButton) {
                return;
            }
            submitButton.disabled = true;
            submitButton.textContent = form.dataset.loadingText;
        });
    });
}

/* -------------------------- Command palette ------------------------- */

function initCommandPalette() {
    const palette = document.getElementById('command-palette');
    const search = document.getElementById('command-search');
    if (!palette || !search) {
        return;
    }

    const items = Array.from(palette.querySelectorAll('[data-command-item]'));
    let activeIndex = 0;

    const visibleItems = () => items.filter((item) => !item.classList.contains('hidden'));

    const setActive = (index) => {
        const visible = visibleItems();
        if (visible.length === 0) {
            return;
        }
        activeIndex = (index + visible.length) % visible.length;
        visible.forEach((item, itemIndex) => item.classList.toggle('is-active', itemIndex === activeIndex));
        visible[activeIndex].scrollIntoView({ block: 'nearest' });
    };

    const filter = () => {
        const query = search.value.trim().toLowerCase();
        items.forEach((item) => {
            const haystack = `${item.dataset.commandLabel || ''} ${item.dataset.commandKeywords || ''}`.toLowerCase();
            item.classList.toggle('hidden', query !== '' && !haystack.includes(query));
        });
        setActive(0);
    };

    const open = () => {
        search.value = '';
        filter();
        openModal(palette);
        setTimeout(() => search.focus(), 40);
    };

    document.querySelectorAll('[data-open-command]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            open();
        });
    });

    search.addEventListener('input', filter);
    search.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            setActive(activeIndex + 1);
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            setActive(activeIndex - 1);
        } else if (event.key === 'Enter') {
            event.preventDefault();
            visibleItems()[activeIndex]?.click();
        }
    });

    items.forEach((item) => {
        item.addEventListener('mouseenter', () => {
            setActive(visibleItems().indexOf(item));
        });
    });

    document.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            event.preventDefault();
            if (palette.classList.contains('hidden')) {
                open();
            } else {
                closeModal(palette);
            }
        }
    });
}

/* --------------------------- Animated stats ------------------------- */

function initCounters() {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    document.querySelectorAll('[data-count]').forEach((element) => {
        const target = Number(element.dataset.count);
        if (!Number.isFinite(target)) {
            return;
        }

        const started = performance.now();
        const duration = 900;
        const prefix = element.dataset.countPrefix || '';
        const suffix = element.dataset.countSuffix || '';

        const tick = (now) => {
            const progress = Math.min(1, Math.max(0, (now - started) / duration));
            const eased = 1 - Math.pow(1 - progress, 3);
            element.textContent = `${prefix}${Math.round(target * eased).toLocaleString('id-ID')}${suffix}`;
            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    });
}
