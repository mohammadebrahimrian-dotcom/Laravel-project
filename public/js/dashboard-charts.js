(function () {
    'use strict';

    const containers = Array.from(document.querySelectorAll('[data-dashboard-chart]'));
    if (containers.length === 0 || window.awccDashboardChartsInitialized) {
        return;
    }
    window.awccDashboardChartsInitialized = true;

    const chartData = window.awccDashboardChartData;
    const locale = document.documentElement.lang || 'en';
    const chartText = chartData && chartData.chart_text ? chartData.chart_text : {};
    const svgNamespace = 'http://www.w3.org/2000/svg';
    const palette = {
        blue: '#0068B7',
        deepBlue: '#004B87',
        lightBlue: '#63A9D8',
        paleBlue: '#B9DDF3',
        navy: '#00365F',
        orange: '#F58220',
        charcoal: '#231F20',
    };
    const statusColors = {
        Paid: palette.blue,
        Pending: palette.lightBlue,
        Overdue: palette.orange,
    };
    const renderedWidths = new WeakMap();
    const renderedCharts = new WeakSet();

    function showState(container, state) {
        const svg = container.querySelector('svg');
        const loading = container.querySelector('[data-chart-loading]');
        const empty = container.querySelector('[data-chart-empty]');
        const error = container.querySelector('[data-chart-error]');
        const tooltip = container.querySelector('.dashboard-chart-tooltip');

        if (loading) {
            loading.hidden = state !== 'loading';
        }
        if (empty) {
            empty.hidden = state !== 'empty';
        }
        if (error) {
            error.hidden = state !== 'error';
        }
        if (svg) {
            svg.hidden = state !== 'chart';
        }
        if (tooltip) {
            tooltip.hidden = true;
        }
    }

    function failCharts(error) {
        console.error('AWCC dashboard charts could not initialize.', error);
        containers.forEach(function (container) {
            showState(container, 'error');
        });
    }

    function validateData() {
        if (!chartData || typeof chartData !== 'object') {
            throw new TypeError('The chart data payload is missing.');
        }

        const periodMonths = Number(chartData.period_months);
        if (![3, 6, 12].includes(periodMonths)) {
            throw new TypeError('The dashboard reporting period is invalid.');
        }

        ['monthly_revenue', 'monthly_bills', 'customer_growth'].forEach(function (key) {
            const series = chartData[key];
            if (!Array.isArray(series) || series.length !== periodMonths || series.some(function (item) {
                return !item
                    || typeof item.key !== 'string'
                    || typeof item.label !== 'string'
                    || typeof item.full_label !== 'string'
                    || !Number.isFinite(Number(item.value))
                    || Number(item.value) < 0;
            })) {
                throw new TypeError('The ' + key + ' chart data must match the selected reporting period.');
            }
        });

        if (!Array.isArray(chartData.billing_statuses) || chartData.billing_statuses.some(function (status) {
            return !status
                || typeof status.label !== 'string'
                || !Number.isFinite(Number(status.value))
                || !Number.isFinite(Number(status.percentage))
                || Number(status.value) < 0;
        })) {
            throw new TypeError('The billing status chart data is invalid.');
        }

        const collectionRate = chartData.payment_collection_rate;
        if (!collectionRate
            || !Number.isFinite(Number(collectionRate.total_billed_amount))
            || !Number.isFinite(Number(collectionRate.paid_amount))
            || Number(collectionRate.total_billed_amount) < 0
            || Number(collectionRate.paid_amount) < 0
            || (collectionRate.percentage !== null
                && (!Number.isFinite(Number(collectionRate.percentage))
                    || Number(collectionRate.percentage) < 0
                    || Number(collectionRate.percentage) > 100))
            || (Number(collectionRate.total_billed_amount) === 0) !== (collectionRate.percentage === null)
            || Number(collectionRate.paid_amount) > Number(collectionRate.total_billed_amount)) {
            throw new TypeError('The payment collection rate data is invalid.');
        }
    }

    function createSvgElement(name, attributes, parent) {
        const element = document.createElementNS(svgNamespace, name);
        Object.keys(attributes).forEach(function (key) {
            element.setAttribute(key, attributes[key]);
        });
        parent.appendChild(element);

        return element;
    }

    function addText(parent, x, y, text, className, anchor) {
        const element = createSvgElement('text', {
            x: x,
            y: y,
            class: className,
            'text-anchor': anchor || 'middle',
        }, parent);
        element.textContent = text;

        return element;
    }

    function formatNumber(value, options) {
        return new Intl.NumberFormat(locale, options || {
            maximumFractionDigits: 0,
        }).format(value);
    }

    function niceStep(value) {
        const exponent = Math.floor(Math.log10(value));
        const fraction = value / Math.pow(10, exponent);
        const niceFraction = fraction <= 1 ? 1 : fraction <= 2 ? 2 : fraction <= 5 ? 5 : 10;

        return niceFraction * Math.pow(10, exponent);
    }

    function chartDimensions(container, chartKey) {
        const isPie = chartKey === 'billing_statuses';
        const width = isPie
            ? 240
            : Math.max(container.clientWidth, 240);
        const height = isPie ? 240 : Math.max(container.clientHeight, 240);
        const margin = isPie
            ? { top: 8, right: 8, bottom: 8, left: 8 }
            : {
                top: 20,
                right: 14,
                bottom: 38,
                left: chartKey === 'monthly_revenue' ? 74 : 54,
            };
        const plotWidth = Math.max(width - margin.left - margin.right, 1);
        const plotHeight = Math.max(height - margin.top - margin.bottom, 1);

        return {
            width: width,
            height: height,
            margin: margin,
            plotWidth: plotWidth,
            plotHeight: plotHeight,
        };
    }

    function addGrid(svg, dimensions, values, currency) {
        const maxValue = Math.max.apply(null, values);
        const step = niceStep(Math.max(maxValue / 4, Number.EPSILON));
        const ceiling = Math.max(step, Math.ceil(maxValue / step) * step);

        for (let tick = 0; tick <= ceiling; tick += step) {
            const y = dimensions.margin.top + dimensions.plotHeight - (tick / ceiling) * dimensions.plotHeight;
            createSvgElement('line', {
                x1: dimensions.margin.left,
                y1: y,
                x2: dimensions.width - dimensions.margin.right,
                y2: y,
                class: 'dashboard-chart-gridline',
                'aria-hidden': 'true',
            }, svg);
            addText(
                svg,
                dimensions.margin.left - 10,
                y + 4,
                formatNumber(tick, currency ? { maximumFractionDigits: 2 } : undefined),
                'dashboard-chart-axis-label',
                'end',
            );
        }

        return ceiling;
    }

    function addMonthLabels(svg, series, dimensions, banded) {
        series.forEach(function (item, index) {
            const position = banded
                ? (index + 0.5) / series.length
                : index / Math.max(series.length - 1, 1);
            const x = dimensions.margin.left + position * dimensions.plotWidth;
            const anchor = !banded && index === 0
                ? 'start'
                : !banded && index === series.length - 1 ? 'end' : 'middle';
            addText(svg, x, dimensions.height - 11, item.label, 'dashboard-chart-axis-label', anchor);
        });
    }

    function smoothPath(points) {
        if (points.length === 0) {
            return '';
        }

        let path = 'M ' + points[0].x + ' ' + points[0].y;
        for (let index = 0; index < points.length - 1; index += 1) {
            const previous = points[index - 1] || points[index];
            const current = points[index];
            const next = points[index + 1];
            const afterNext = points[index + 2] || next;
            const controlOne = {
                x: current.x + (next.x - previous.x) / 6,
                y: current.y + (next.y - previous.y) / 6,
            };
            const controlTwo = {
                x: next.x - (afterNext.x - current.x) / 6,
                y: next.y - (afterNext.y - current.y) / 6,
            };
            path += ' C ' + controlOne.x + ' ' + controlOne.y
                + ', ' + controlTwo.x + ' ' + controlTwo.y
                + ', ' + next.x + ' ' + next.y;
        }

        return path;
    }

    function addTooltipHandler(container) {
        const svg = container.querySelector('svg');
        const tooltip = container.querySelector('.dashboard-chart-tooltip');

        function tooltipTarget(target) {
            return target instanceof Element ? target.closest('[data-tooltip]') : null;
        }

        function showTooltip(target) {
            if (!target || !target.dataset.tooltip) {
                return;
            }
            tooltip.textContent = target.dataset.tooltip;
            tooltip.hidden = false;
        }

        svg.addEventListener('pointerover', function (event) {
            showTooltip(tooltipTarget(event.target));
        });
        svg.addEventListener('pointerout', function (event) {
            const nextTarget = tooltipTarget(event.relatedTarget);
            if (!nextTarget || !svg.contains(nextTarget)) {
                tooltip.hidden = true;
            }
        });
        svg.addEventListener('focusin', function (event) {
            showTooltip(tooltipTarget(event.target));
        });
        svg.addEventListener('focusout', function (event) {
            if (!tooltipTarget(event.relatedTarget)) {
                tooltip.hidden = true;
            }
        });
    }

    function renderSeries(container, series, chartKey, title, currency) {
        const svg = container.querySelector('svg');
        const values = series.map(function (item) { return Number(item.value); });
        if (!values.some(function (value) { return value > 0; })) {
            showState(container, 'empty');

            return;
        }

        const dimensions = chartDimensions(container, chartKey);
        const ceiling = addGrid(svg, dimensions, values, currency);
        const points = series.map(function (item, index) {
            return {
                x: dimensions.margin.left + (index / Math.max(series.length - 1, 1)) * dimensions.plotWidth,
                y: dimensions.margin.top + dimensions.plotHeight
                    - (Number(item.value) / ceiling) * dimensions.plotHeight,
                item: item,
            };
        });
        const path = smoothPath(points);
        const definitions = createSvgElement('defs', {}, svg);
        if (chartKey === 'monthly_revenue') {
            const gradient = createSvgElement('linearGradient', {
                id: 'dashboard-revenue-line-gradient',
                x1: '0',
                x2: '1',
                y1: '0',
                y2: '0',
            }, definitions);
            createSvgElement('stop', {
                offset: '0%',
                'stop-color': palette.blue,
            }, gradient);
            createSvgElement('stop', {
                offset: '100%',
                'stop-color': palette.lightBlue,
            }, gradient);
        }
        if (chartKey === 'monthly_revenue' || chartKey === 'customer_growth') {
            const areaGradient = createSvgElement('linearGradient', {
                id: chartKey === 'monthly_revenue'
                    ? 'dashboard-revenue-area-gradient'
                    : 'dashboard-customer-area-gradient',
                x1: '0',
                x2: '0',
                y1: '0',
                y2: '1',
            }, definitions);
            const startStop = createSvgElement('stop', {
                offset: '0%',
                'stop-color': palette.lightBlue,
                'stop-opacity': chartKey === 'monthly_revenue' ? '0.2' : '0.24',
            }, areaGradient);
            createSvgElement('stop', {
                offset: '100%',
                'stop-color': palette.lightBlue,
                'stop-opacity': '0.015',
            }, areaGradient);
            if (chartKey === 'monthly_revenue') {
                startStop.setAttribute('stop-color', palette.blue);
            }
            const baseline = dimensions.margin.top + dimensions.plotHeight;
            createSvgElement('path', {
                d: path + ' L ' + points[points.length - 1].x + ' ' + baseline
                    + ' L ' + points[0].x + ' ' + baseline + ' Z',
                class: 'dashboard-chart-area',
                fill: chartKey === 'monthly_revenue'
                    ? 'url(#dashboard-revenue-area-gradient)'
                    : 'url(#dashboard-customer-area-gradient)',
                'aria-hidden': 'true',
            }, svg);
        }

        createSvgElement('path', {
            d: path,
            class: 'dashboard-chart-line'
                + (chartKey === 'monthly_revenue' ? ' is-revenue' : '')
                + (chartKey === 'customer_growth' ? ' is-customers' : ''),
            fill: 'none',
        }, svg);

        points.forEach(function (point) {
            const formatted = currency
                ? formatNumber(point.item.value, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' AFN'
                : formatNumber(point.item.value);
            const label = currency
                ? chartText.paid_month_value + ' ' + point.item.full_label + ': ' + formatted
                : point.item.full_label + ': ' + formatted;
            const marker = createSvgElement('circle', {
                cx: point.x,
                cy: point.y,
                r: 4.5,
                class: 'dashboard-chart-point'
                    + (chartKey === 'monthly_revenue' ? ' is-revenue' : '')
                    + (chartKey === 'customer_growth' ? ' is-customers' : ''),
                tabindex: 0,
                role: 'img',
                'aria-label': label,
                'data-tooltip': label,
            }, svg);
            createSvgElement('title', {}, marker).textContent = label;
        });

        addMonthLabels(svg, series, dimensions, false);
        svg.setAttribute('viewBox', '0 0 ' + dimensions.width + ' ' + dimensions.height);
        container.setAttribute('aria-label', title + ' ' + chartText.period_label);
        showState(container, 'chart');
    }

    function renderBars(container, series) {
        const svg = container.querySelector('svg');
        const values = series.map(function (item) { return Number(item.value); });
        if (!values.some(function (value) { return value > 0; })) {
            showState(container, 'empty');

            return;
        }

        const dimensions = chartDimensions(container, 'monthly_bills');
        const ceiling = addGrid(svg, dimensions, values, false);
        const bandWidth = dimensions.plotWidth / series.length;
        const barWidth = bandWidth * 0.62;

        series.forEach(function (item, index) {
            const x = dimensions.margin.left + index * bandWidth + (bandWidth - barWidth) / 2;
            const barHeight = (Number(item.value) / ceiling) * dimensions.plotHeight;
            const label = item.full_label + ': ' + formatNumber(item.value) + ' ' + chartText.bills_count;
            const bar = createSvgElement('rect', {
                x: x,
                y: dimensions.margin.top + dimensions.plotHeight - barHeight,
                width: barWidth,
                height: barHeight,
                rx: Math.min(7, barWidth / 2),
                class: 'dashboard-chart-bar',
                fill: palette.blue,
                style: '--chart-index: ' + index,
                tabindex: 0,
                role: 'img',
                'aria-label': label,
                'data-tooltip': label,
            }, svg);
            createSvgElement('title', {}, bar).textContent = label;
        });

        addMonthLabels(svg, series, dimensions, true);
        svg.setAttribute('viewBox', '0 0 ' + dimensions.width + ' ' + dimensions.height);
        container.setAttribute('aria-label', chartText.monthly_bills_aria);
        showState(container, 'chart');
    }

    function renderDoughnut(container, statuses) {
        const svg = container.querySelector('svg');
        const total = statuses.reduce(function (sum, status) {
            return sum + Number(status.value);
        }, 0);
        if (total === 0) {
            showState(container, 'empty');

            return;
        }

        const center = 120;
        const radius = 78;
        const circumference = 2 * Math.PI * radius;
        let offset = 0;

        createSvgElement('circle', {
            cx: center,
            cy: center,
            r: radius,
            class: 'dashboard-doughnut-track',
            'aria-hidden': 'true',
        }, svg);

        statuses.forEach(function (status) {
            const value = Number(status.value);
            if (value === 0) {
                return;
            }
            const segmentLength = circumference * value / total;
            const label = status.label + ': ' + formatNumber(value) + ' ' + chartText.bills_count + ' ('
                + formatNumber(Number(status.percentage), { maximumFractionDigits: 1 }) + chartText.percent + ')';
            const segment = createSvgElement('circle', {
                cx: center,
                cy: center,
                r: radius,
                class: 'dashboard-doughnut-segment',
                stroke: statusColors[status.key] || palette.blue,
                'stroke-dasharray': segmentLength + ' ' + (circumference - segmentLength),
                'stroke-dashoffset': -offset,
                transform: 'rotate(-90 120 120)',
                tabindex: 0,
                role: 'img',
                'aria-label': label,
                'data-tooltip': label,
            }, svg);
            createSvgElement('title', {}, segment).textContent = label;
            offset += segmentLength;
        });

        addText(svg, center, 116, formatNumber(total), 'dashboard-doughnut-total');
        addText(svg, center, 138, chartText.bills_count, 'dashboard-doughnut-caption');
        svg.setAttribute('viewBox', '0 0 240 240');
        container.setAttribute('aria-label', chartText.billing_status_aria);
        showState(container, 'chart');
    }

    function renderGauge(container, rateData) {
        if (rateData.percentage === null) {
            showState(container, 'empty');

            return;
        }

        const svg = container.querySelector('svg');
        const path = 'M 24 120 A 96 96 0 0 1 216 120';
        createSvgElement('path', {
            d: path,
            class: 'dashboard-gauge-track',
            pathLength: 100,
            'aria-hidden': 'true',
        }, svg);
        const progress = createSvgElement('path', {
            d: path,
            class: 'dashboard-gauge-progress',
            pathLength: 100,
            'stroke-dasharray': rateData.percentage + ' 100',
            tabindex: 0,
            role: 'img',
            'aria-label': chartText.collection_rate_aria + ': '
                + formatNumber(rateData.percentage, { minimumFractionDigits: 1, maximumFractionDigits: 1 }) + chartText.percent,
            'data-tooltip': formatNumber(rateData.percentage, { minimumFractionDigits: 1, maximumFractionDigits: 1 })
                + chartText.percent + ' ' + chartText.recorded_value_paid,
        }, svg);
        createSvgElement('title', {}, progress).textContent = progress.getAttribute('aria-label');
        svg.setAttribute('viewBox', '0 0 240 140');
        container.setAttribute('aria-label', chartText.collection_rate_aria);
        showState(container, 'chart');
    }

    function render(container) {
        const chartKey = container.dataset.dashboardChart;
        const width = Math.max(container.clientWidth, 200);
        if (renderedCharts.has(container) && renderedWidths.get(container) === width) {
            return;
        }

        if (!renderedCharts.has(container)) {
            showState(container, 'loading');
        }
        const svg = container.querySelector('svg');
        try {
            svg.replaceChildren();
            if (chartKey === 'billing_statuses') {
                renderDoughnut(container, chartData.billing_statuses);
            } else if (chartKey === 'monthly_bills') {
                renderBars(container, chartData.monthly_bills);
            } else if (chartKey === 'payment_collection_rate') {
                renderGauge(container, chartData.payment_collection_rate);
            } else {
                const titles = {
                    monthly_revenue: chartText.paid_month_value,
                    customer_growth: chartText.customer_growth,
                };
                const series = chartData[chartKey];
                if (!titles[chartKey] || !Array.isArray(series)) {
                    throw new TypeError('Unknown dashboard chart: ' + chartKey);
                }
                renderSeries(container, series, chartKey, titles[chartKey], chartKey === 'monthly_revenue');
            }
            renderedCharts.add(container);
            renderedWidths.set(container, width);
        } catch (error) {
            console.error('AWCC dashboard chart "' + chartKey + '" failed to render.', error);
            showState(container, 'error');
        }
    }

    containers.forEach(function (container) {
        const svg = container.querySelector('svg');
        if (!svg) {
            console.error('AWCC dashboard chart container has no SVG element.', container);
            showState(container, 'error');

            return;
        }
        addTooltipHandler(container);
    });

    try {
        validateData();
    } catch (error) {
        failCharts(error);

        return;
    }

    containers.forEach(render);
    if (typeof ResizeObserver === 'function') {
        const observer = new ResizeObserver(function (entries) {
            entries.forEach(function (entry) {
                render(entry.target);
            });
        });
        containers.forEach(function (container) {
            observer.observe(container);
        });
    } else {
        let resizeTimer;
        window.addEventListener('resize', function () {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(function () {
                containers.forEach(render);
            }, 120);
        });
    }
})();
