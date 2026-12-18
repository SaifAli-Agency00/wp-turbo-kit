<?php
if (!defined('ABSPATH')) exit;
$tkmo_s     = TKMO_Core::get();
$tkmo_caps  = TKMO_Core::server_caps();
$tkmo_stats = TKMO_Core::get_stats();
global $wpdb;
$tkmo_logs  = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}tkmo_log ORDER BY created_at DESC LIMIT 50");
?>
<div class="tkmo-wrap" id="tkmo-app">

    <!-- ══ TOPBAR ═══════════════════════════════════════════════════ -->
    <div class="tkmo-topbar">
        <div class="tkmo-topbar-left">
            <span class="tkmo-logo">⚡</span>
            <div>
                <h1>Turbo Kit</h1>
                <span class="tkmo-version">v<?php echo esc_html( TKMO_VERSION ); ?> — Media Optimizer</span>
            </div>
        </div>
        <div class="tkmo-topbar-right">
            <span class="tkmo-server-pill <?php echo esc_attr( $tkmo_caps['imagick'] ? 'green' : ( $tkmo_caps['gd'] ? 'yellow' : 'red' ) ); ?>">
                <?php echo esc_html( $tkmo_caps['imagick'] ? '⚡ Imagick' : ( $tkmo_caps['gd'] ? '✓ GD' : '❌ No Library' ) ); ?>
            </span>
            <a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin.php?page=turbo-kit-media-optimizer&tkmo_reset_wizard=1' ), 'tkmo_reset_wizard' ) ); ?>" class="tkmo-topbar-link">Re-run Setup</a>
        </div>
    </div>

    <!-- ══ STAT CARDS ════════════════════════════════════════════════ -->
    <div class="tkmo-stat-row">
        <div class="tkmo-stat-card" data-color="purple">
            <div class="tkmo-stat-icon">🖼</div>
            <div class="tkmo-stat-body">
                <span class="tkmo-stat-num" id="js-stat-total"><?php echo esc_html( number_format_i18n( $tkmo_stats['total'] ) ); ?></span>
                <span class="tkmo-stat-label">Images Optimized</span>
            </div>
            <div class="tkmo-stat-ring"></div>
        </div>
        <div class="tkmo-stat-card" data-color="green">
            <div class="tkmo-stat-icon">💾</div>
            <div class="tkmo-stat-body">
                <span class="tkmo-stat-num" id="js-stat-saved"><?php echo esc_html( $tkmo_stats['saved_f'] ); ?></span>
                <span class="tkmo-stat-label">Space Saved</span>
            </div>
            <div class="tkmo-stat-ring"></div>
        </div>
        <div class="tkmo-stat-card" data-color="blue">
            <div class="tkmo-stat-icon">⏳</div>
            <div class="tkmo-stat-body">
                <span class="tkmo-stat-num" id="js-stat-pending"><?php echo esc_html( number_format_i18n( $tkmo_stats['pending'] ) ); ?></span>
                <span class="tkmo-stat-label">Images Pending</span>
            </div>
            <div class="tkmo-stat-ring"></div>
        </div>
        <div class="tkmo-stat-card" data-color="orange">
            <div class="tkmo-stat-icon">⚙️</div>
            <div class="tkmo-stat-body">
                <span class="tkmo-stat-num"><?php echo esc_html( $tkmo_s['quality'] ); ?>%</span>
                <span class="tkmo-stat-label">Current Quality</span>
            </div>
            <div class="tkmo-stat-ring"></div>
        </div>
    </div>

    <!-- ══ MAIN GRID ══════════════════════════════════════════════════ -->
    <div class="tkmo-grid">

        <!-- ── LEFT COLUMN ─────────────────────────────────────── -->
        <div class="tkmo-col-main">

            <!-- BULK OPTIMIZER -->
            <div class="tkmo-panel" id="panel-bulk">
                <div class="tkmo-panel-head">
                    <h2><span class="tkmo-panel-icon">🚀</span> Bulk Image Optimizer</h2>
                    <span class="tkmo-badge" id="js-pending-badge"><?php echo esc_html( $tkmo_stats['pending'] ); ?> pending</span>
                </div>
                <div class="tkmo-panel-body">
                    <?php if (!$tkmo_caps['can_convert']): ?>
                    <div class="tkmo-alert error">
                        ❌ No image processing library found. Please enable <strong>GD with WebP</strong> or <strong>Imagick</strong> from your hosting control panel.
                    </div>
                    <?php else: ?>

                    <p class="tkmo-panel-desc">Converts all JPG/PNG images to WebP and compresses them under <strong><?php echo esc_html( $tkmo_s['max_kb'] ); ?>KB</strong>. Processes 5 images at a time to avoid timeouts.</p>

                    <!-- Progress -->
                    <div id="js-bulk-prog" style="display:none">
                        <div class="tkmo-progress-track">
                            <div class="tkmo-progress-fill" id="js-prog-fill"></div>
                        </div>
                        <div class="tkmo-prog-meta">
                            <span id="js-prog-txt">Starting…</span>
                            <span id="js-prog-pct">0%</span>
                        </div>
                    </div>

                    <!-- Log -->
                    <div id="js-bulk-log" class="tkmo-bulk-log" style="display:none"></div>

                    <!-- Actions -->
                    <div class="tkmo-bulk-actions">
                        <button id="js-bulk-start" class="tkmo-btn primary large">
                            <span class="btn-icon">🚀</span>
                            Start Optimization
                            <span class="btn-sub" id="js-bulk-sub"><?php echo esc_html( $tkmo_stats['pending'] ); ?> images</span>
                        </button>
                        <button id="js-bulk-stop" class="tkmo-btn ghost" style="display:none">
                            ⏹ Stop
                        </button>
                        <button id="js-bulk-reset" class="tkmo-btn ghost small" title="Reset optimization status to re-process all images">
                            ↺ Reset All
                        </button>
                    </div>
                    <div id="js-bulk-done"></div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- UNUSED IMAGES -->
            <div class="tkmo-panel" id="panel-unused">
                <div class="tkmo-panel-head">
                    <h2><span class="tkmo-panel-icon">🔍</span> Unused Images</h2>
                    <span class="tkmo-badge orange" id="js-unused-count-badge">Not scanned</span>
                </div>
                <div class="tkmo-panel-body">
                    <p class="tkmo-panel-desc">Scans posts, pages, widgets, ACF fields, WooCommerce galleries, and option values to find images not referenced anywhere.</p>

                    <button id="js-scan-btn" class="tkmo-btn secondary">
                        <span class="btn-icon">🔍</span> Scan for Unused Images
                    </button>

                    <div id="js-scan-loading" class="tkmo-scan-loading" style="display:none">
                        <div class="tkmo-scan-dots"><span></span><span></span><span></span></div>
                        <p>Scanning database… this may take a moment on large sites.</p>
                    </div>

                    <div id="js-unused-result" style="display:none">
                        <div id="js-unused-info" class="tkmo-unused-info"></div>
                        <div id="js-unused-grid" class="tkmo-unused-grid"></div>
                        <div id="js-unused-actions" class="tkmo-unused-actions" style="display:none">
                            <div class="tkmo-unused-select-row">
                                <label class="tkmo-checkbox-label">
                                    <input type="checkbox" id="js-sel-all"> Select All
                                </label>
                                <span id="js-sel-count" style="color:#888;font-size:12px"></span>
                            </div>
                            <div class="tkmo-unused-btn-row">
                                <button id="js-del-sel" class="tkmo-btn danger" disabled>🗑 Delete Selected</button>
                                <button id="js-del-all" class="tkmo-btn danger outline">🗑 Delete ALL</button>
                            </div>
                            <div id="js-del-msg" class="tkmo-del-msg"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LOG -->
            <div class="tkmo-panel" id="panel-log">
                <div class="tkmo-panel-head">
                    <h2><span class="tkmo-panel-icon">📋</span> Optimization Log</h2>
                    <button id="js-clear-log" class="tkmo-btn ghost small">🗑 Clear</button>
                </div>
                <div class="tkmo-panel-body tkmo-log-wrap">
                <?php if (empty($tkmo_logs)): ?>
                    <div class="tkmo-empty-log">
                        <span>📭</span>
                        <p>No images optimized yet.<br>Run the Bulk Optimizer or upload a new image.</p>
                    </div>
                <?php else: ?>
                    <table class="tkmo-log-table">
                        <thead><tr><th>File</th><th>Before</th><th>After</th><th>Saved</th><th>Date</th></tr></thead>
                        <tbody>
                        <?php foreach($tkmo_logs as $tkmo_row):
                            $tkmo_sv  = max(0,(int)$tkmo_row->original_size-(int)$tkmo_row->new_size);
                            $tkmo_pct = $tkmo_row->original_size>0 ? round($tkmo_sv/$tkmo_row->original_size*100,1):0;
                        ?>
                        <tr class="<?php echo esc_attr( $tkmo_row->status ? '' : 'tkmo-log-skip' ); ?>">
                            <td class="tkmo-log-file" title="<?php echo esc_attr($tkmo_row->file_name) ?>"><?php echo esc_html($tkmo_row->file_name) ?></td>
                            <td><?php echo esc_html( TKMO_Core::fmt_bytes( $tkmo_row->original_size ) ); ?></td>
                            <td><?php echo esc_html( TKMO_Core::fmt_bytes( $tkmo_row->new_size ) ); ?></td>
                            <td><span class="tkmo-log-saved">-<?php echo esc_html( $tkmo_pct ); ?>%</span> <?php echo esc_html( TKMO_Core::fmt_bytes( $tkmo_sv ) ); ?></td>
                            <td class="tkmo-log-date"><?php echo esc_html( wp_date( 'M j, g:i a', strtotime( $tkmo_row->created_at ) ) ); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
                </div>
            </div>

        </div><!-- .tkmo-col-main -->

        <!-- ── RIGHT COLUMN ────────────────────────────────────── -->
        <div class="tkmo-col-side">

            <!-- SETTINGS -->
            <div class="tkmo-panel" id="panel-settings">
                <div class="tkmo-panel-head">
                    <h2><span class="tkmo-panel-icon">⚙️</span> Settings</h2>
                </div>
                <div class="tkmo-panel-body">
                <form id="js-settings-form">

                    <div class="tkmo-field">
                        <label>Image Quality</label>
                        <div class="tkmo-range-wrap">
                            <input type="range" name="quality" min="30" max="95" value="<?php echo esc_html( $tkmo_s['quality'] ); ?>" id="js-quality">
                            <span id="js-q-display"><?php echo esc_html( $tkmo_s['quality'] ); ?>%</span>
                        </div>
                        <p class="tkmo-field-hint">75–85 recommended</p>
                    </div>

                    <div class="tkmo-field">
                        <label>Max File Size</label>
                        <div class="tkmo-input-group">
                            <input type="number" name="max_kb" min="10" max="500" value="<?php echo esc_html( $tkmo_s['max_kb'] ); ?>">
                            <span>KB</span>
                        </div>
                        <p class="tkmo-field-hint">Quality reduces until file fits</p>
                    </div>

                    <div class="tkmo-field">
                        <label>Skip Files Under</label>
                        <div class="tkmo-input-group">
                            <input type="number" name="skip_small" min="0" max="100" value="<?php echo esc_attr( $tkmo_s['skip_small'] ?? 10 ); ?>">
                            <span>KB</span>
                        </div>
                        <p class="tkmo-field-hint">Tiny images not worth converting</p>
                    </div>

                    <div class="tkmo-divider"></div>

                    <div class="tkmo-toggle-row">
                        <div>
                            <strong>Auto-Convert Uploads</strong>
                            <p>New uploads auto-convert to WebP</p>
                        </div>
                        <label class="tkmo-toggle">
                            <input type="checkbox" name="auto_webp" <?php checked( ! empty( $tkmo_s['auto_webp'] ) ); ?>>
                            <span class="tkmo-toggle-slider"></span>
                        </label>
                    </div>

                    <div class="tkmo-toggle-row">
                        <div>
                            <strong>Convert Thumbnails</strong>
                            <p>Also convert all registered sizes</p>
                        </div>
                        <label class="tkmo-toggle">
                            <input type="checkbox" name="convert_thumbs" <?php checked( ! empty( $tkmo_s['convert_thumbs'] ) ); ?>>
                            <span class="tkmo-toggle-slider"></span>
                        </label>
                    </div>

                    <div class="tkmo-toggle-row">
                        <div>
                            <strong>Keep Originals</strong>
                            <p>Keep JPG/PNG alongside WebP. If off, the old JPG/PNG files are deleted, so images already placed in posts by their old link will break.</p>
                        </div>
                        <label class="tkmo-toggle">
                            <input type="checkbox" name="keep_original" <?php checked( ! empty( $tkmo_s['keep_original'] ) ); ?>>
                            <span class="tkmo-toggle-slider"></span>
                        </label>
                    </div>

                    <button type="submit" class="tkmo-btn primary full" style="margin-top:16px">
                        💾 Save Settings
                    </button>
                    <div id="js-settings-msg" class="tkmo-settings-msg"></div>
                </form>
                </div>
            </div>

            <!-- SERVER INFO -->
            <div class="tkmo-panel" id="panel-server">
                <div class="tkmo-panel-head">
                    <h2><span class="tkmo-panel-icon">🖥</span> Server Info</h2>
                </div>
                <div class="tkmo-panel-body">
                    <div class="tkmo-server-list">
                        <div class="tkmo-server-item <?php echo esc_attr( $tkmo_caps['imagick'] ? 'ok' : 'na' ); ?>">
                            <span><?php echo esc_html( $tkmo_caps['imagick'] ? '✅' : '—' ); ?> Imagick</span>
                            <span><?php echo esc_html( $tkmo_caps['imagick'] ? 'Active' : 'Not installed' ); ?></span>
                        </div>
                        <div class="tkmo-server-item <?php echo esc_attr( $tkmo_caps['gd'] ? 'ok' : 'fail' ); ?>">
                            <span><?php echo esc_html( $tkmo_caps['gd'] ? '✅' : '❌' ); ?> GD + WebP</span>
                            <span><?php echo esc_html( $tkmo_caps['gd'] ? 'Active' : 'Not available' ); ?></span>
                        </div>
                        <div class="tkmo-server-item ok">
                            <span>🐘 PHP</span>
                            <span><?php echo esc_html( $tkmo_caps['php'] ); ?></span>
                        </div>
                        <div class="tkmo-server-item ok">
                            <span>💾 Memory</span>
                            <span><?php echo esc_html( $tkmo_caps['memory'] ); ?></span>
                        </div>
                        <div class="tkmo-server-item ok">
                            <span>⏱ Max Exec</span>
                            <span><?php echo esc_html( $tkmo_caps['max_exec'] ); ?>s</span>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- .tkmo-col-side -->
    </div><!-- .tkmo-grid -->

</div><!-- .tkmo-wrap -->
