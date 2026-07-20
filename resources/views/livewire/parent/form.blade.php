        <style>
            :root {
                --blue: #1a56db;
                --blue-dark: #1341b0;
            }

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'Segoe UI', system-ui, sans-serif;
            }

            .wiz {
                max-width: 780px;
                margin: 0 auto;
                padding: 0;
            }

            /* Step bar */
            .step-bar {
                display: flex;
                align-items: center;
                gap: 0;
                margin-bottom: 28px;
                padding: 20px 24px 0;
            }

            .step-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 4px;
                flex: 1;
                position: relative;
            }

            .step-item:not(:last-child)::after {
                content: '';
                position: absolute;
                top: 14px;
                left: calc(50% + 18px);
                right: calc(-50% + 18px);
                height: 2px;
                background: var(--border, #e5e7eb);
                z-index: 0;
            }

            .step-item.done:not(:last-child)::after {
                background: var(--blue);
            }

            .step-dot {
                width: 28px;
                height: 28px;
                border-radius: 50%;
                border: 2px solid var(--border, #e5e7eb);
                background: var(--surface-2, #fff);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 12px;
                font-weight: 500;
                color: var(--text-muted, #9ca3af);
                z-index: 1;
                position: relative;
            }

            .step-item.active .step-dot {
                border-color: var(--blue);
                background: var(--blue);
                color: #fff;
            }

            .step-item.done .step-dot {
                border-color: var(--blue);
                background: var(--blue);
                color: #fff;
            }

            .step-label {
                font-size: 11px;
                color: var(--text-muted, #9ca3af);
                text-align: center;
            }

            .step-item.active .step-label {
                color: var(--blue);
                font-weight: 500;
            }

            .step-item.done .step-label {
                color: var(--text-secondary, #6b7280);
            }

            /* Card */
            .wiz-card {
                background: var(--surface-2, #fff);
                border: 0.5px solid var(--border, #e5e7eb);
                border-radius: 12px;
                margin: 0 0 16px;
                overflow: hidden;
            }

            .wiz-head {
                padding: 20px 24px 16px;
                border-bottom: 0.5px solid var(--border, #e5e7eb);
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .wiz-head-icon {
                width: 36px;
                height: 36px;
                border-radius: 8px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
                flex-shrink: 0;
            }

            .wiz-head h2 {
                font-size: 16px;
                font-weight: 500;
                color: var(--text-primary, #111);
            }

            .wiz-head p {
                font-size: 13px;
                color: var(--text-secondary, #6b7280);
                margin-top: 2px;
            }

            .wiz-body {
                padding: 20px 24px;
            }

            /* Grid */
            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 14px 20px;
            }

            .form-grid .full {
                grid-column: 1/-1;
            }

            .form-group {
                display: flex;
                flex-direction: column;
                gap: 5px;
            }

            .form-group label {
                font-size: 12px;
                font-weight: 500;
                color: var(--text-secondary, #6b7280);
                text-transform: uppercase;
                letter-spacing: .04em;
            }

            .form-group input,
            .form-group select {
                height: 36px;
                padding: 0 10px;
                border: 0.5px solid var(--border-strong, #d1d5db);
                border-radius: var(--radius, 8px);
                font-size: 14px;
                color: var(--text-primary, #111);
                background: var(--surface-2, #fff);
                outline: none;
                width: 100%;
            }

            .form-group input:focus,
            .form-group select:focus {
                border-color: var(--blue);
                box-shadow: 0 0 0 3px rgba(26, 86, 219, .1);
            }

            .form-group input::placeholder {
                color: var(--text-muted, #9ca3af);
            }

            .form-group select {
                cursor: pointer;
            }

            /* Divider */
            .section-divider {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 6px 0 18px;
                color: var(--text-muted, #9ca3af);
                font-size: 12px;
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: .05em;
            }

            .section-divider::before,
            .section-divider::after {
                content: '';
                flex: 1;
                height: 0.5px;
                background: var(--border, #e5e7eb);
            }

            /* Footer */
            .wiz-footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 14px 24px;
                border-top: 0.5px solid var(--border, #e5e7eb);
                background: var(--surface-1, #f9fafb);
            }

            .wiz-footer-left {
                font-size: 12px;
                color: var(--text-muted, #9ca3af);
            }

            .btn-back {
                background: transparent;
                border: 0.5px solid var(--border-strong, #d1d5db);
                border-radius: var(--radius, 8px);
                padding: 8px 18px;
                font-size: 13px;
                font-weight: 500;
                color: var(--text-secondary, #6b7280);
                cursor: pointer;
            }

            .btn-back:hover {
                background: var(--surface-1, #f9fafb);
            }

            .btn-next {
                background: var(--blue);
                border: none;
                border-radius: var(--radius, 8px);
                padding: 8px 22px;
                font-size: 13px;
                font-weight: 500;
                color: #fff;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .btn-next:hover {
                background: var(--blue-dark);
            }

            .btn-submit {
                background: var(--blue);
                border: none;
                border-radius: var(--radius, 8px);
                padding: 8px 22px;
                font-size: 13px;
                font-weight: 500;
                color: #fff;
                cursor: pointer;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .btn-submit:hover {
                background: var(--blue-dark);
            }

            /* Progress bar */
            .progress-track {
                height: 3px;
                background: var(--border, #e5e7eb);
            }

            .progress-fill {
                height: 3px;
                background: var(--blue);
                transition: width .3s ease;
            }

            /* Review */
            .review-section {
                margin-bottom: 18px;
            }

            .review-section h3 {
                font-size: 12px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: .05em;
                color: var(--text-muted, #9ca3af);
                margin-bottom: 10px;
                padding-bottom: 6px;
                border-bottom: 0.5px solid var(--border, #e5e7eb);
            }

            .review-row {
                display: flex;
                justify-content: space-between;
                padding: 5px 0;
                font-size: 13px;
                border-bottom: 0.5px solid var(--border, #e5e7eb);
            }

            .review-row:last-child {
                border-bottom: none;
            }

            .review-row span:first-child {
                color: var(--text-secondary, #6b7280);
            }

            .review-row span:last-child {
                color: var(--text-primary, #111);
                font-weight: 500;
                text-align: right;
                max-width: 60%;
                word-break: break-word;
            }

            /* Success */
            .success-wrap {
                text-align: center;
                padding: 32px 24px;
            }

            .success-icon {
                width: 56px;
                height: 56px;
                border-radius: 50%;
                background: #dcfce7;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 16px;
                font-size: 24px;
            }

            .success-wrap h2 {
                font-size: 18px;
                font-weight: 500;
                color: var(--text-primary, #111);
                margin-bottom: 8px;
            }

            .success-wrap p {
                font-size: 14px;
                color: var(--text-secondary, #6b7280);
            }

            /* Hidden */
            .pane {
                display: none;
            }

            .pane.active {
                display: block;
            }

            /* Password row */
            .pass-wrap {
                position: relative;
            }

            .pass-wrap input {
                padding-right: 36px;
            }

            .pass-wrap .eye {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                cursor: pointer;
                color: var(--text-muted, #9ca3af);
                font-size: 15px;
                padding: 0;
            }

            /* Info banner */
            .info-banner {
                background: var(--bg-accent, #eff6ff);
                border: 0.5px solid var(--border-accent, #bfdbfe);
                border-radius: 8px;
                padding: 10px 14px;
                font-size: 12px;
                color: var(--text-accent, #1d4ed8);
                display: flex;
                gap: 8px;
                align-items: flex-start;
                margin-bottom: 16px;
            }
        </style>
        <div class="wiz" role="main">

            <!-- Step indicators -->
            <div class="step-bar" id="stepBar"></div>

            <!-- Progress -->
            <div class="progress-track">
                <div class="progress-fill" id="progressFill" style="width:{{ $step * 25 }}%"></div>
            </div>

            @include('livewire.parent.account')
            @include('livewire.parent.father')
            @include('livewire.parent.mother')
            @include('livewire.parent.review')

            <!-- Success -->
            <div class="pane wiz-card" id="paneSuccess">
                <div class="success-wrap">
                    <div class="success-icon" aria-hidden="true">✓</div>
                    <h2>Registration complete</h2>
                    <p>The parent account has been created.<br>Login credentials have been sent to the registered email.
                    </p>
                    <button class="btn-next" style="margin:20px auto 0;display:inline-flex;"
                        onclick="resetWiz()">Register
                        another parent</button>
                </div>
            </div>
        </div>
