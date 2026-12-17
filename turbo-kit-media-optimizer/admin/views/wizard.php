<?php if (!defined('ABSPATH')) exit; ?>
<div class="tkmo-wizard-overlay" id="tkmo-wizard">

    <div class="tkmo-wizard-box">

        <!-- Logo / Header -->
        <div class="tkmo-wiz-header">
            <div class="tkmo-wiz-logo">⚡</div>
            <h1>Welcome to <span>Turbo Kit</span></h1>
            <p>Let's set up your image optimizer in 3 quick steps.</p>
        </div>

        <!-- Steps indicator -->
        <div class="tkmo-wiz-steps">
            <div class="tkmo-wiz-step active" data-step="1"><span>1</span> Server Check</div>
            <div class="tkmo-wiz-step"        data-step="2"><span>2</span> Configure</div>
            <div class="tkmo-wiz-step"        data-step="3"><span>3</span> Ready!</div>
        </div>

        <!-- STEP 1: Server Check -->
        <div class="tkmo-wiz-panel active" id="wiz-step-1">
            <h2>🖥 Checking your server…</h2>
            <div class="tkmo-wiz-checks" id="wiz-checks">
                <div class="tkmo-check-item" id="chk-imagick">
                    <span class="chk-spinner">⏳</span>
                    <span class="chk-label">Imagick Extension</span>
                    <span class="chk-result"></span>
                </div>
                <div class="tkmo-check-item" id="chk-gd">
                    <span class="chk-spinner">⏳</span>
                    <span class="chk-label">GD + WebP Support</span>
                    <span class="chk-result"></span>
                </div>
                <div class="tkmo-check-item" id="chk-php">
                    <span class="chk-spinner">⏳</span>
                    <span class="chk-label">PHP Version</span>
                    <span class="chk-result"></span>
                </div>
                <div class="tkmo-check-item" id="chk-memory">
                    <span class="chk-spinner">⏳</span>
                    <span class="chk-label">Memory Limit</span>
                    <span class="chk-result"></span>
                </div>
                <div class="tkmo-check-item" id="chk-write">
                    <span class="chk-spinner">⏳</span>
                    <span class="chk-label">Upload Directory Writable</span>
                    <span class="chk-result"></span>
                </div>
            </div>
            <div id="wiz-check-msg" style="display:none;margin-top:16px"></div>
            <div class="tkmo-wiz-foot">
                <button class="tkmo-wiz-btn primary" id="wiz-next-1" disabled>Continue →</button>
            </div>
        </div>

        <!-- STEP 2: Configure -->
        <div class="tkmo-wiz-panel" id="wiz-step-2">
            <h2>⚙️ Configure your settings</h2>
            <div class="tkmo-wiz-form">

                <div class="tkmo-wiz-field">
                    <label>Image Quality</label>
                    <div class="tkmo-range-wrap">
                        <input type="range" id="wiz-quality" name="quality" min="30" max="95" value="82">
                        <span id="wiz-q-val">82%</span>
                    </div>
                    <p class="tkmo-hint">75–85 is the sweet spot — great quality, small file.</p>
                </div>

                <div class="tkmo-wiz-field">
                    <label>Target Max Size per Image</label>
                    <div class="tkmo-wiz-inline">
                        <input type="number" id="wiz-maxkb" name="max_kb" min="10" max="500" value="100">
                        <span>KB</span>
                    </div>
                    <p class="tkmo-hint">Plugin will reduce quality until the file is under this limit.</p>
                </div>

                <div class="tkmo-wiz-toggle-row">
                    <div class="tkmo-wiz-toggle-item">
                        <div>
                            <strong>Auto-Convert New Uploads</strong>
                            <p>Convert JPG/PNG to WebP when you upload</p>
                        </div>
                        <label class="tkmo-toggle">
                            <input type="checkbox" id="wiz-auto" name="auto_webp" checked>
                            <span class="tkmo-toggle-slider"></span>
                        </label>
                    </div>
                    <div class="tkmo-wiz-toggle-item">
                        <div>
                            <strong>Keep Original Files</strong>
                            <p>Keep JPG/PNG alongside the new WebP</p>
                        </div>
                        <label class="tkmo-toggle">
                            <input type="checkbox" id="wiz-keep" name="keep_original" checked>
                            <span class="tkmo-toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="tkmo-wiz-foot">
                <button class="tkmo-wiz-btn ghost" id="wiz-back-2">← Back</button>
                <button class="tkmo-wiz-btn primary" id="wiz-next-2">Save & Continue →</button>
            </div>
        </div>

        <!-- STEP 3: Done -->
        <div class="tkmo-wiz-panel" id="wiz-step-3">
            <div class="tkmo-wiz-success">
                <div class="tkmo-success-icon">🎉</div>
                <h2>You're all set!</h2>
                <p>Turbo Kit is configured and ready to optimize your images.</p>
                <div class="tkmo-wiz-recap" id="wiz-recap"></div>
                <button class="tkmo-wiz-btn primary large" id="wiz-go-dashboard">Open Dashboard →</button>
            </div>
        </div>

    </div><!-- .tkmo-wizard-box -->
</div><!-- .tkmo-wizard-overlay -->
