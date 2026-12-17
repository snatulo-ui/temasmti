(function ($) {
    wp.customize.bind('ready', function () {
        var maxSlides = 20;
        var countSetting = wp.customize('srtema_slider_count');
        if (!countSetting) return;

        function getCount() {
            var val = parseInt(countSetting.get(), 10);
            if (isNaN(val) || val < 1) val = 3;
            if (val > maxSlides) val = maxSlides;
            return val;
        }

        function updateSlideVisibility() {
            var currentCount = getCount();
            for (var i = 1; i <= maxSlides; i++) {
                var show = i <= currentCount;
                var fields = ['header', 'image', 'badge', 'title', 'desc', 'btn_text', 'btn_url'];
                fields.forEach(function (f) {
                    var ctrl = wp.customize.control('srtema_slide_' + i + '_' + f);
                    if (ctrl) {
                        ctrl.active.set(show);
                    }
                });
            }

            // Update +/- button states
            var $addBtn = $('#srtema-add-slide-btn');
            var $removeBtn = $('#srtema-remove-slide-btn');
            var $info = $('#srtema-slide-count-info');
            if ($info.length) {
                $info.text('Menampilkan ' + currentCount + ' dari ' + maxSlides + ' slide');
            }
            if ($addBtn.length) {
                $addBtn.prop('disabled', currentCount >= maxSlides);
            }
            if ($removeBtn.length) {
                $removeBtn.prop('disabled', currentCount <= 1);
            }
        }

        // Inject + / - toolbar into slider section
        var sliderSection = wp.customize.section('srtema_slider_section');
        if (sliderSection) {
            sliderSection.expanded.bind(function (isExpanded) {
                if (isExpanded) {
                    setTimeout(function () {
                        if ($('#srtema-slider-toolbar').length === 0) {
                            var $container = $('#sub-accordion-section-srtema_slider_section');
                            if ($container.length) {
                                var toolbarHtml =
                                    '<li id="srtema-slider-toolbar" style="padding:12px 12px 6px; background:#f0f6fc; border:1px solid #c3c4c7; border-radius:4px; margin:10px 12px;">' +
                                    '  <div style="display:flex; gap:8px; align-items:center; justify-content:space-between; flex-wrap:wrap;">' +
                                    '    <button type="button" id="srtema-add-slide-btn" class="button button-primary" style="font-weight:600;">+ Tambah Slide</button>' +
                                    '    <button type="button" id="srtema-remove-slide-btn" class="button">− Kurangi Slide</button>' +
                                    '  </div>' +
                                    '  <p id="srtema-slide-count-info" style="margin:8px 0 2px; font-size:12px; color:#3c434a;"></p>' +
                                    '</li>';
                                // Insert right after srtema_slider_count control
                                var $afterCtrl = $('#customize-control-srtema_slider_interval');
                                if ($afterCtrl.length) {
                                    $afterCtrl.after(toolbarHtml);
                                } else {
                                    $container.append(toolbarHtml);
                                }

                                $('#srtema-add-slide-btn').on('click', function () {
                                    var c = getCount();
                                    if (c < maxSlides) {
                                        countSetting.set(c + 1);
                                        updateSlideVisibility();
                                    }
                                });

                                $('#srtema-remove-slide-btn').on('click', function () {
                                    var c = getCount();
                                    if (c > 1) {
                                        countSetting.set(c - 1);
                                        updateSlideVisibility();
                                    }
                                });

                                updateSlideVisibility();
                            }
                        } else {
                            updateSlideVisibility();
                        }
                    }, 100);
                }
            });
        }

        countSetting.bind(function () {
            updateSlideVisibility();
        });

        updateSlideVisibility();
    });
})(jQuery);
