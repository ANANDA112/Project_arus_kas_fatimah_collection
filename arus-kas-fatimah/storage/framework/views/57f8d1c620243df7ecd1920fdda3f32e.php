<div>
    <?php echo $__env->make('livewire.cashflow._quick-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="fc-stat-grid">
        <div class="fc-stat-card">
            <div class="stat-icon"><i class="fas fa-arrow-down"></i></div>
            <div class="stat-label">Total Pemasukan</div>
            <div class="stat-value">Rp<?php echo e(number_format($totalIncome, 0, ',', '.')); ?></div>
        </div>
        <div class="fc-stat-card">
            <div class="stat-icon"><i class="fas fa-arrow-up"></i></div>
            <div class="stat-label">Total Pengeluaran</div>
            <div class="stat-value">Rp<?php echo e(number_format($totalExpense, 0, ',', '.')); ?></div>
        </div>
        <div class="fc-stat-card balance-card">
            <div class="stat-icon"><i class="fas fa-wallet"></i></div>
            <div class="stat-label">Saldo Akhir</div>
            <div class="stat-value">Rp<?php echo e(number_format($balance, 0, ',', '.')); ?></div>
        </div>
    </div>

    <div class="fc-chart-container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;flex-wrap:wrap;gap:0.75rem;">
            <div style="display:flex;align-items:center;gap:1rem;">
                <h3 style="font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:700;color:var(--fc-brown);">
                    <i class="fas fa-chart-line" style="margin-right:0.5rem;color:var(--fc-pink-dark);"></i> Grafik Arus Kas (<?php echo e($periodLabel); ?>)
                </h3>
                <div class="fc-period-filter">
                    <button class="fc-period-btn <?php echo e($period === 'day' ? 'active' : ''); ?>" wire:click="setPeriod('day')">Hari</button>
                    <button class="fc-period-btn <?php echo e($period === 'month' ? 'active' : ''); ?>" wire:click="setPeriod('month')">Bulan</button>
                    <button class="fc-period-btn <?php echo e($period === 'year' ? 'active' : ''); ?>" wire:click="setPeriod('year')">Tahun</button>
                </div>
            </div>
            <div style="display:flex;gap:1rem;font-size:0.75rem;">
                <span><span style="display:inline-block;width:12px;height:4px;border-radius:2px;background:#f7dfe2;margin-right:0.35rem;vertical-align:middle;"></span> Pemasukan</span>
                <span><span style="display:inline-block;width:12px;height:4px;border-radius:2px;background:#6D4E3A;margin-right:0.35rem;vertical-align:middle;"></span> Pengeluaran</span>
            </div>
        </div>
        <div style="position:relative;width:100%;height:300px;">
            <canvas id="cashflowChart"></canvas>
        </div>
        <div style="margin-top:0.75rem;font-size:0.75rem;color:var(--fc-brown-light);text-align:right;border-top:1px solid var(--fc-brown-border);padding-top:0.6rem;">
            <i class="fas fa-calendar-alt" style="margin-right:0.35rem;"></i> <?php echo e($periodRange); ?>

        </div>
    </div>

    <div class="fc-card">
        <div class="fc-card-header">
            <h3><i class="fas fa-clock" style="margin-right:0.5rem;"></i> Transaksi Terbaru</h3>
            <a href="<?php echo e(route('reports')); ?>" style="font-size:0.8rem;color:var(--fc-brown);text-decoration:none;font-weight:500;transition:all 0.2s;">
                Lihat Semua <i class="fas fa-arrow-right" style="margin-left:0.3rem;transition:transform 0.2s;"></i>
            </a>
        </div>
        <div class="fc-card-body" style="padding:0;">
            <table class="fc-table">
                <thead>
                    <tr>
                        <th>Tanggal</th><th>Deskripsi</th><th>Tipe</th><th>Pemasukan</th><th>Pengeluaran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $recentTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($t->transaction_date->format('d/m/Y')); ?></td>
                            <td><?php echo e($t->description); ?></td>
                            <td>
                                <span class="fc-badge <?php echo e($t->type === 'income' ? 'fc-badge-income' : 'fc-badge-expense'); ?>">
                                    <i class="fas <?php echo e($t->type === 'income' ? 'fa-arrow-down' : 'fa-arrow-up'); ?>"></i>
                                    <?php echo e($t->type === 'income' ? 'Pemasukan' : 'Pengeluaran'); ?>

                                </span>
                            </td>
                            <td class="amount-income"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t->type==='income'): ?>Rp<?php echo e(number_format($t->amount,0,',','.')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td>
                            <td class="amount-expense"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($t->type==='expense'): ?>Rp<?php echo e(number_format($t->amount,0,',','.')); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="5" style="text-align:center;padding:2rem;color:var(--fc-brown-light);">Belum ada transaksi.</td></tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
    <script>
        initChart();
        document.addEventListener('livewire:navigated', function() { initChart(); });
        document.addEventListener('livewire:update', function() { setTimeout(initChart, 50); });

        function initChart() {
            const c = document.getElementById('cashflowChart');
            if (!c) return;
            if (window._cfChart) window._cfChart.destroy();

            const ctx = c.getContext('2d');
            const pink = '#f7dfe2';
            const brown = '#6D4E3A';
            const pinkAlpha = (a) => `rgba(247, 223, 226, ${a})`;
            const brownAlpha = (a) => `rgba(109, 78, 58, ${a})`;

            const gradient1 = ctx.createLinearGradient(0, 0, 0, 280);
            gradient1.addColorStop(0, pinkAlpha(0.5));
            gradient1.addColorStop(1, pinkAlpha(0.02));

            const gradient2 = ctx.createLinearGradient(0, 0, 0, 280);
            gradient2.addColorStop(0, brownAlpha(0.3));
            gradient2.addColorStop(1, brownAlpha(0.02));

            var currentPeriod = <?php echo json_encode($period, 15, 512) ?>;
            var pointR = currentPeriod === 'day' ? 3 : (currentPeriod === 'year' ? 6 : 4);
            var tickConf = { color: '#6D4E3A', font: { size: 10, family: 'Poppins' } };
            if (currentPeriod === 'day') {
                tickConf.maxRotation = 0;
                tickConf.minRotation = 0;
                tickConf.autoSkip = true;
                tickConf.autoSkipPadding = 25;
            } else if (currentPeriod === 'month') {
                tickConf.maxRotation = 0;
                tickConf.minRotation = 0;
                tickConf.autoSkip = false;
            } else {
                tickConf.maxRotation = 0;
                tickConf.minRotation = 0;
                tickConf.autoSkip = false;
            }

            window._cfChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
                    datasets: [
                        {
                            label: 'Pemasukan',
                            data: <?php echo json_encode($chartIncome, 15, 512) ?>,
                            borderColor: pink,
                            backgroundColor: gradient1,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: pink,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: pointR,
                            pointHoverRadius: pointR + 4,
                            pointHoverBackgroundColor: pink,
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 3,
                        },
                        {
                            label: 'Pengeluaran',
                            data: <?php echo json_encode($chartExpense, 15, 512) ?>,
                            borderColor: brown,
                            backgroundColor: gradient2,
                            borderWidth: 2.5,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: brown,
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: pointR,
                            pointHoverRadius: pointR + 4,
                            pointHoverBackgroundColor: brown,
                            pointHoverBorderColor: '#fff',
                            pointHoverBorderWidth: 3,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: brownAlpha(0.95),
                            titleColor: '#FAF9F6',
                            bodyColor: '#FAF9F6',
                            padding: 14,
                            cornerRadius: 10,
                            boxPadding: 4,
                            usePointStyle: true,
                            callbacks: {
                                label: function(ctx) {
                                    return ctx.dataset.label+': Rp '+Number(ctx.parsed.y).toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: tickConf
                        },
                        y: {
                            grid: { color: brownAlpha(0.06) },
                            ticks: {
                                color: '#6D4E3A', font: { size: 10, family: 'Poppins' },
                                callback: function(v) {
                                    if(v>=1000000) return 'Rp'+(v/1000000).toFixed(1)+'Jt';
                                    if(v>=1000) return 'Rp'+(v/1000).toFixed(0)+'Rb';
                                    return 'Rp'+v;
                                }
                            }
                        }
                    },
                    interaction: { intersect: false, mode: 'index' },
                    elements: {
                        line: { borderJoinStyle: 'round' }
                    }
                }
            });
        }

        function runDashboardAnimations() {
            var cards = document.querySelectorAll('.fc-stat-card');
            if (cards.length && window.gsap) {
                gsap.fromTo(cards, { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.5, stagger: 0.12, ease: 'power2.out' });
            }
            var chartEl = document.querySelector('.fc-chart-container');
            if (chartEl && window.gsap) {
                gsap.fromTo(chartEl, { opacity: 0, y: 20 }, { opacity: 1, y: 0, duration: 0.6, delay: 0.2, ease: 'power2.out' });
            }
            var rows = document.querySelectorAll('.fc-table tbody tr');
            if (rows.length && window.gsap) {
                gsap.fromTo(rows, { opacity: 0, x: -15 }, { opacity: 1, x: 0, duration: 0.35, stagger: 0.05, ease: 'power1.out', delay: 0.3 });
            }
            if (window.anime) {
                var statValues = document.querySelectorAll('.fc-stat-card .stat-value');
                statValues.forEach(function(el) {
                    if (el.hasAttribute('data-orig')) return;
                    var text = el.textContent.trim();
                    var num = parseInt(text.replace(/[^0-9]/g, ''), 10);
                    if (isNaN(num) || num === 0) return;
                    var prefix = text.startsWith('Rp') ? 'Rp' : '';
                    el.setAttribute('data-orig', text);
                    el.textContent = prefix + '0';
                    try {
                        anime({
                            targets: { val: 0 },
                            val: num,
                            duration: 1200,
                            delay: 400,
                            easing: 'easeOutQuart',
                            round: 1,
                            update: function(anim) {
                                el.textContent = prefix + Number(anim.animations[0].currentValue).toLocaleString('id-ID');
                            },
                            complete: function() {
                                el.textContent = prefix + num.toLocaleString('id-ID');
                            }
                        });
                    } catch(e) {
                        el.textContent = el.getAttribute('data-orig');
                    }
                });
            } else {
                var statValues = document.querySelectorAll('.fc-stat-card .stat-value');
                statValues.forEach(function(el) {
                    el.style.opacity = '1';
                });
            }
        }
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', runDashboardAnimations);
        } else {
            runDashboardAnimations();
        }
        document.addEventListener('livewire:navigated', function() { setTimeout(runDashboardAnimations, 100); });
        document.addEventListener('livewire:update', function() { setTimeout(runDashboardAnimations, 100); });
    </script>
</div>
<?php /**PATH C:\xampp\htdocs\arus-kas-fatimah\arus-kas-fatimah\resources\views/livewire/cashflow/dashboard.blade.php ENDPATH**/ ?>