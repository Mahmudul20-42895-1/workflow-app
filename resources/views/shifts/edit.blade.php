<x-layouts.app>
    <x-slot:title>Edit Custom Shift — {{ $shift->shift_name }}</x-slot:title>
    <x-slot:header>Edit Shift</x-slot:header>

    @push('styles')
    <style>
      /* Custom deep dark blueprint graph background */
      body {
        background-color: #020306 !important;
        background-image: 
          linear-gradient(rgba(255, 255, 255, 0.018) 1px, transparent 1px),
          linear-gradient(90deg, rgba(255, 255, 255, 0.018) 1px, transparent 1px) !important;
        background-size: 32px 32px !important;
      }

      /* Topbar header matching Shifts index page */
      .topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 32px;
        padding: 0 4px;
      }
      @media (max-width: 767px), (max-height: 500px) and (pointer: coarse) {
        .topbar { display: none !important; }
      }
      .topbar h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.1;
        color: #fff;
      }
      .topbar .tools {
        display: flex;
        align-items: center;
        gap: 12px;
      }
      .topbar .search {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 280px;
        max-width: 100%;
        height: 42px;
        padding: 0 10px 0 16px;
        border-radius: 999px;
        background: #121923;
        border: 1px solid #222c3b;
        color: #8da0bd;
        transition: border-color .15s;
      }
      .topbar .search:focus-within { border-color: #00d2d3; }
      .topbar .search input {
        flex: 1;
        min-width: 0;
        background: none;
        border: 0;
        outline: 0;
        color: #f1f5f9;
        font-size: 13.5px;
      }
      .topbar .search input::placeholder { color: #6f829f; }
      .topbar .search kbd {
        font-size: 12px;
        color: #aab6cc;
        background: #1a2230;
        border: 1px solid #2b3648;
        border-radius: 6px;
        padding: 2px 7px;
      }
      .topbar .icon-btn {
        position: relative;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 0;
        background: none;
        color: #9aa6b8;
        cursor: pointer;
        display: grid;
        place-items: center;
        padding: 0;
        transition: color .15s, background .15s;
      }
      .topbar .icon-btn:hover { color: #fff; background: #131b28; }
      .topbar .dot {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #ef4444;
      }

      .edit-page-layout {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0 4px 60px 4px;
        gap: 56px;
        color: #f1f5f9;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        box-sizing: border-box;
      }

      @media (max-width: 1200px) {
        .edit-page-layout {
          flex-direction: column;
          padding: 0 4px 60px 4px;
          gap: 48px;
        }
      }

      .edit-shift-wrapper {
        flex: 1 1 640px;
        max-width: 740px;
        width: 100%;
      }

      .edit-shift-wrapper h1 {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
        margin: 0 0 20px;
      }

      .form-section {
        margin-bottom: 16px;
      }

      .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
      }

      .section-label {
        font-size: 13px;
        font-weight: 500;
        color: #cbd5e1;
      }

      .char-counter {
        display: none;
      }

      .custom-input-box {
        width: 100%;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 10px;
        padding: 10px 14px;
        color: #ffffff;
        font-size: 13.5px;
      }
      .edit-shift-wrapper #shiftName,
      .edit-shift-wrapper textarea,
      .edit-shift-wrapper select,
      .edit-shift-wrapper .currency-trigger,
      .edit-shift-wrapper .income-input-wrap,
      .edit-shift-wrapper .time-input-wrap,
      .edit-shift-wrapper .apply-box,
      .edit-shift-wrapper .color-hex-badge,
      .edit-shift-wrapper #colorHexBadge,
      .edit-shift-wrapper fieldset {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-radius: 10px !important;
      }
      .edit-shift-wrapper .time-dropdown,
      .edit-shift-wrapper .currency-dropdown {
        background: rgba(6, 9, 18, 0.55) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-radius: 12px !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.55) !important;
      }
      .edit-shift-wrapper button[type="button"].btn-reset,
      .edit-shift-wrapper button[type="reset"],
      .edit-shift-wrapper button[type="submit"],
      .edit-shift-wrapper .btn-save {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
        border-radius: 999px !important;
        box-shadow: none !important;
        transition: background-color .15s ease, color .15s ease, transform .12s ease !important;
      }
      .edit-shift-wrapper button[type="submit"]:active,
      .edit-shift-wrapper .btn-save:active,
      .edit-shift-wrapper button[type="reset"]:active {
        background: #ffffff !important;
        border-color: #ffffff !important;
        color: #0b0f19 !important;
        transform: scale(.96);
      }
      .edit-shift-wrapper .time-input-wrap input,
      .edit-shift-wrapper .income-input-wrap input,
      .edit-shift-wrapper #hourlyRateInput {
        background: transparent !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
      }
      .edit-shift-wrapper .break-pill:not(.active),
      .edit-shift-wrapper .break-chip:not(.active),
      .edit-shift-wrapper .break-custom-input {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
        border-radius: 999px !important;
      }
      .edit-shift-wrapper .break-pill.active,
      .edit-shift-wrapper .break-chip.active {
        background: #ffffff !important;
        border: 1px solid #ffffff !important;
        color: #0b0f19 !important;
        box-shadow: none !important;
      }
      .edit-shift-wrapper .time-dropdown,
      .edit-shift-wrapper .currency-dropdown {
        background: #090c14 !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 12px !important;
        box-shadow: 0 16px 36px rgba(0, 0, 0, 0.7) !important;
      }
      .edit-shift-wrapper .time-dropdown li.on,
      .edit-shift-wrapper .time-dropdown li.selected,
      .edit-shift-wrapper .time-dropdown li.active,
      .edit-shift-wrapper .time-dropdown li:active {
        background: #ffffff !important;
        color: #0b0f19 !important;
      }
      .edit-shift-wrapper .time-dropdown li:hover:not(.on) {
        background: rgba(255, 255, 255, 0.08) !important;
        color: #ffffff !important;
      }
      .edit-shift-wrapper button[type="submit"],
      .edit-shift-wrapper .btn-save {
        background: #0b0f19 !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
        border-radius: 999px !important;
        box-shadow: none !important;
        transition: background-color .15s ease, color .15s ease, transform .12s ease !important;
      }
      .edit-shift-wrapper button[type="submit"]:active,
      .edit-shift-wrapper .btn-save:active {
        background: #ffffff !important;
        border-color: #ffffff !important;
        color: #0b0f19 !important;
        transform: scale(.96);
      }
        outline: none;
        transition: border-color .15s, box-shadow .15s;
      }
      .custom-input-box:focus {
        border-color: #00d2d3;
        box-shadow: 0 0 0 3px rgba(0, 210, 211, 0.15);
      }
      .custom-input-box::placeholder {
        color: #475569;
      }

      .two-col {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
      }

      .time-input-group {
        position: relative;
      }
      .time-input-group label {
        display: block;
        font-size: 11px;
        color: #94a3b8;
        margin-bottom: 6px;
      }

      .time-input-wrap {
        position: relative;
        background: #0d1527;
        border: 1px solid #1e293b;
        border-radius: 12px;
        display: flex;
        align-items: center;
        padding: 0 14px;
        height: 44px;
        transition: border-color .15s;
      }
      .time-input-wrap:focus-within {
        border-color: #00d2d3;
      }
      .time-input-wrap input {
        flex: 1;
        background: transparent;
        border: 0;
        outline: none;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        min-width: 0;
      }
      .time-input-wrap svg {
        width: 16px;
        height: 16px;
        color: #64748b;
        flex-shrink: 0;
        pointer-events: none;
      }

      /* Time Dropdown List */
      .time-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        max-height: 200px;
        overflow-y: auto;
        background: #0c1527;
        border: 1px solid #1e293b;
        border-radius: 12px;
        padding: 6px;
        list-style: none;
        z-index: 50;
        box-shadow: 0 16px 36px rgba(0,0,0,0.8);
        scrollbar-width: thin;
      }
      .time-input-group.open .time-dropdown {
        display: block;
      }
      .time-dropdown li {
        padding: 8px 12px;
        font-size: 13px;
        border-radius: 8px;
        color: #cbd5e1;
        cursor: pointer;
        transition: background .15s;
      }
      .time-dropdown li:hover {
        background: rgba(0, 210, 211, 0.15);
        color: #ffffff;
      }
      .time-dropdown li.on {
        background: #00d2d3;
        color: #05131d;
        font-weight: 700;
      }

      /* Break Chips */
      .chips-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
      }
      .break-chip {
        padding: 10px 18px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        color: #94a3b8;
        background: #0d1527;
        border: 1px solid #1e293b;
        cursor: pointer;
        transition: all .15s;
      }
      .break-chip:hover {
        border-color: #334155;
        color: #ffffff;
      }
      .break-chip.active {
        background: #00d2d3;
        border-color: #00d2d3;
        color: #041a22;
        font-weight: 700;
        box-shadow: none;
      }
      .break-custom-input {
        width: 90px;
        padding: 10px 14px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
        color: #94a3b8;
        background: #0d1527;
        border: 1px solid #1e293b;
        outline: none;
        text-align: center;
        transition: all .15s;
      }
      .break-custom-input:focus {
        border-color: #00d2d3;
        color: #fff;
      }

      /* Hide ugly browser number spinner arrows */
      input[type="number"]::-webkit-outer-spin-button,
      input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
      }
      input[type="number"] {
        -moz-appearance: textfield;
        appearance: textfield;
      }

      /* Currency Selector Dropdown matching screenshot */
      .currency-selector-wrap {
        position: relative;
        user-select: none;
      }
      .currency-trigger {
        background: #0d1527;
        border: 1px solid #1e293b;
        border-radius: 14px;
        padding: 8px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: border-color .15s, box-shadow .15s;
        height: 52px;
      }
      .currency-selector-wrap.open .currency-trigger {
        border-color: #00d2d3;
        box-shadow: 0 0 0 2px rgba(0, 210, 211, 0.2);
      }
      .curr-left {
        display: flex;
        align-items: center;
        gap: 10px;
      }
      .curr-symbol-badge {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #141f33;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 11px;
        flex-shrink: 0;
      }
      .curr-meta {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
      }
      .curr-meta .curr-code {
        font-size: 13.5px;
        font-weight: 700;
        color: #ffffff;
      }
      .curr-meta .curr-name {
        font-size: 11px;
        color: #8da0bd;
      }
      .curr-arrow {
        color: #64748b;
        transition: transform .2s ease;
      }
      .currency-selector-wrap.open .curr-arrow {
        transform: rotate(180deg);
        color: #00d2d3;
      }

      .currency-dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        width: 100%;
        background: #0d1624;
        border: 1px solid #1f2b3e;
        border-radius: 16px;
        box-shadow: 0 20px 45px rgba(0,0,0,0.85);
        padding: 6px;
        z-index: 60;
        list-style: none;
      }
      .currency-selector-wrap.open .currency-dropdown-menu {
        display: block;
      }
      .curr-opt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        border-radius: 12px;
        cursor: pointer;
        transition: background .15s;
      }
      .curr-opt:hover {
        background: rgba(255, 255, 255, 0.05);
      }
      .curr-opt.selected {
        background: #0d2836;
      }
      .curr-opt.selected .curr-symbol-badge {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
      }
      .curr-check {
        color: #00d2d3;
        display: none;
      }
      .curr-opt.selected .curr-check {
        display: block;
      }

      /* Summary Box */
      .summary-card {
        background: #0c1527;
        border: 1px solid #1a2538;
        border-radius: 14px;
        display: grid;
        grid-template-columns: 1fr 1fr 1.2fr;
        padding: 16px 20px;
        margin-top: 14px;
        align-items: center;
      }
      .summary-col {
        border-right: 1px solid #1e293b;
        padding-right: 12px;
      }
      .summary-col:last-child {
        border-right: none;
        padding-right: 0;
        padding-left: 14px;
      }
      .summary-col:nth-child(2) {
        padding-left: 14px;
      }
      .summary-col label {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-bottom: 4px;
      }
      .summary-col .val {
        font-size: 15px;
        font-weight: 800;
        color: #ffffff;
      }
      .summary-col .val.net-val {
        color: #00d2d3;
      }

      /* Description Textarea */
      .desc-textarea {
        width: 100%;
        background: #0d1527;
        border: 1px solid #1e293b;
        border-radius: 12px;
        padding: 14px 16px;
        color: #ffffff;
        font-size: 13px;
        min-height: 86px;
        resize: none;
        outline: none;
        transition: border-color .15s;
      }
      .desc-textarea:focus {
        border-color: #00d2d3;
      }
      .desc-textarea::placeholder {
        color: #475569;
      }

      /* Color Picker Section */
      .color-picker-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 6px;
      }
      .color-preset-btn {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid transparent;
        cursor: pointer;
        transition: transform .15s, border-color .15s;
        padding: 0;
        position: relative;
      }
      .color-preset-btn:hover {
        transform: scale(1.15);
      }
      .color-preset-btn.active {
        border-color: #ffffff;
        box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.4);
        transform: scale(1.15);
      }
      .color-wheel-wrap {
        position: relative;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: conic-gradient(red, yellow, lime, aqua, blue, magenta, red);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 2px;
        transition: transform .15s;
      }
      .color-wheel-wrap:hover {
        transform: scale(1.15);
      }
      .color-wheel-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .color-wheel-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        border: none;
        padding: 0;
      }
      .color-hex-tag {
        font-family: 'JetBrains Mono', monospace;
        font-size: 12px;
        font-weight: 600;
        color: #94a3b8;
        background: #0d1527;
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #1e293b;
        letter-spacing: 0.04em;
      }

      /* Propagation Box */
      .propagation-fieldset {
        border: 1px solid #1a2538;
        border-radius: 14px;
        padding: 16px 20px 18px;
        background: #080f1e;
        position: relative;
        margin-top: 26px;
      }
      .propagation-legend {
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        padding: 0 8px;
        margin-left: -4px;
      }
      .radio-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        padding: 6px 0;
        font-size: 12px;
        line-height: 1.45;
        color: #cbd5e1;
        user-select: none;
      }
      .radio-label input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        width: 16px;
        height: 16px;
        border: 1.5px solid #475569;
        border-radius: 50%;
        background: transparent;
        margin-top: 2px;
        flex-shrink: 0;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: border-color .15s;
      }
      .radio-label input[type="radio"]:checked {
        border-color: #00d2d3;
        background: #00d2d3;
        box-shadow: inset 0 0 0 3px #080f1e;
      }

      /* Action Buttons */
      .form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 14px;
        margin-top: 36px;
      }
      .btn-reset {
        padding: 10px 24px;
        border-radius: 10px;
        background: #0d1527;
        border: 1px solid #1e293b;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s, border-color .15s;
      }
      .btn-reset:hover {
        background: #162035;
        border-color: #334155;
      }
      .btn-save {
        padding: 10px 24px;
        border-radius: 10px;
        background: #00d2d3;
        border: none;
        color: #03161f;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: none;
        transition: background .15s, opacity .15s;
      }
      .btn-save:hover {
        opacity: 0.92;
      }

      /* ---------- Live Preview Card Section (Right Column) ---------- */
      .preview-pane {
        position: sticky;
        top: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
        max-width: 380px;
        flex-shrink: 0;
        margin-left: auto;
        padding-top: 56px;
      }

      @media (max-width: 1200px) {
        .preview-pane {
          margin: 0;
          padding-top: 0;
          max-width: 380px;
        }
      }
      .preview-label-box {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .06em;
      }
      .preview-label-box .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #00d2d3;
        box-shadow: 0 0 10px #00d2d3;
      }

      .preview-card {
        --glow: #4b3b98; --chip: #8b5cf6; --accent: #a78bfa;
        position: relative; overflow: hidden;
        border-radius: 24px; padding: 24px 22px 24px;
        border: 1px solid rgba(255,255,255,.08);
        background:
          radial-gradient(90% 38% at 50% 0%, color-mix(in srgb, var(--glow) 75%, transparent), transparent 100%),
          linear-gradient(180deg, color-mix(in srgb, var(--glow) 22%, #151518) 0%, #151518 42%, #131316 100%);
        box-shadow: 0 24px 60px rgba(0,0,0,.6);
        display: flex; flex-direction: column; min-height: 420px;
        container-type: inline-size;
        --cardbg: #141417; background-origin: border-box; background-repeat: no-repeat;
      }
      .preview-card::after {
        display: none;
      }
      .preview-card .deco {
        position: absolute; top: 46%; left: 0; right: auto; width: calc(60cqw + 24px); height: auto;
        aspect-ratio: 200 / 560; transform: translateY(-50%); opacity: .65; pointer-events: none; overflow: visible;
      }

      @keyframes orbitHalfCW {
        0% { transform: rotate(-90deg); }
        50% { transform: rotate(90deg); }
        100% { transform: rotate(-90deg); }
      }
      @keyframes orbitHalfCCW {
        0% { transform: rotate(90deg); }
        50% { transform: rotate(-90deg); }
        100% { transform: rotate(90deg); }
      }
      .preview-card .orb-cw { animation: orbitHalfCW ease-in-out infinite; }
      .preview-card .orb-ccw { animation: orbitHalfCCW ease-in-out infinite; }

      .preview-card .title {
        display: flex; align-items: center; flex-wrap: wrap; gap: 8px; margin: 10px 0 2px;
        padding-left: calc(57.6cqw + 4px); justify-content: flex-end; position: relative; z-index: 1; text-align: right;
      }
      .preview-card .title h2 {
        margin: 0; min-width: 0; max-width: 100%; text-align: right; font-size: 22px; line-height: 1.2;
        overflow: hidden; overflow-wrap: anywhere; display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; line-clamp: 2;
        color: #fff; font-weight: 600; letter-spacing: -0.01em;
      }

      .preview-card .value {
        position: absolute; left: 4cqw; top: 46%; transform: translateY(-50%); margin: 0;
        display: flex; flex-direction: row; align-items: baseline; gap: 6px; line-height: 1; z-index: 1;
      }
      .preview-card .value b {
        font-size: clamp(44px, 18cqw, 72px); font-weight: 400; margin-right: 0; font-variant-numeric: tabular-nums; color: #fff; letter-spacing: -0.02em;
      }
      .preview-card .value span { font-size: calc(9px + 1.3cqw); position: relative; top: -2px; color: #94a3b8; }
      .preview-card .value span small { display: block; font-size: inherit; line-height: 1.25; margin-top: 2px; }

      .preview-card .rows {
        position: absolute; right: 20px; top: 46%; bottom: auto; transform: translateY(-50%); margin: 0; padding: 0;
        list-style: none; display: flex; flex-direction: column; justify-content: flex-start; gap: 20px;
        max-width: calc(100% - 57.6cqw - 46px); text-align: right; z-index: 1;
      }
      .preview-card .rows li {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 2px;
        font-size: 19px;
        color: #94a3b8;
      }
      .preview-card .rows li b {
        display: block;
        margin-top: 2px;
        color: #fff;
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        font-size: 11px;
        letter-spacing: 0;
      }

      .preview-card .desc {
        position: absolute; left: 16px; right: 16px; bottom: 62px; min-height: 0;
        text-align: center; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-shadow: none;
        margin: 0; color: #c9c9d1; line-height: 1.35; z-index: 1;
      }

      .preview-card .preview-badge {
        margin-top: auto; position: relative; z-index: 1;
        height: 32px; width: 44%; min-width: 90px; align-self: center; font-size: 12px; font-weight: 600;
        border-radius: 8px; border: 0; background: #26262b; color: #cbd5e1;
        display: inline-flex; align-items: center; justify-content: center;
      }

      /* Final transparent overrides (highest cascade priority) */
      .edit-shift-wrapper .time-dropdown,
      .edit-shift-wrapper .currency-dropdown {
        background: rgba(6, 9, 18, 0.52) !important;
        backdrop-filter: blur(16px) !important;
        -webkit-backdrop-filter: blur(16px) !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
      }
      .edit-shift-wrapper [class*="hex"],
      .edit-shift-wrapper [id*="hex"],
      .edit-shift-wrapper [id*="Hex"] {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.14) !important;
      }
      .edit-shift-wrapper button:not(.break-pill.active):not(.break-chip.active):not([data-color]):not([style*="background"]) {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.16) !important;
        color: #ffffff !important;
        box-shadow: none !important;
      }
      .edit-shift-wrapper button[type="submit"],
      .edit-shift-wrapper button[type="reset"],
      .edit-shift-wrapper .btn-save,
      .edit-shift-wrapper .btn-reset {
        background: transparent !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        color: #ffffff !important;
        border-radius: 999px !important;
        padding: 10px 26px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        box-shadow: none !important;
        transition: background-color .15s ease, color .15s ease, transform .12s ease !important;
      }
      .edit-shift-wrapper button[type="submit"]:hover,
      .edit-shift-wrapper button[type="reset"]:hover,
      .edit-shift-wrapper .btn-save:hover,
      .edit-shift-wrapper .btn-reset:hover,
      .edit-shift-wrapper button[type="submit"]:active,
      .edit-shift-wrapper button[type="reset"]:active,
      .edit-shift-wrapper .btn-save:active,
      .edit-shift-wrapper .btn-reset:active {
        background: #ffffff !important;
        border-color: #ffffff !important;
        color: #0b0f19 !important;
      }
      .edit-shift-wrapper button[type="submit"]:active,
      .edit-shift-wrapper button[type="reset"]:active,
      .edit-shift-wrapper .btn-save:active,
      .edit-shift-wrapper .btn-reset:active {
        transform: scale(.96);
      }
      .edit-shift-wrapper .req,
      .edit-shift-wrapper .required,
      .edit-shift-wrapper [class*="symbol"],
      .edit-shift-wrapper [id*="Symbol"],
      .edit-shift-wrapper .currency-symbol,
      .edit-shift-wrapper .rate-symbol,
      .edit-shift-wrapper label span[style*="#00d2d3"],
      .edit-shift-wrapper span[style*="#00d2d3"] {
        color: #ffffff !important;
      }
      .edit-shift-wrapper input[type="radio"] {
        accent-color: #ffffff !important;
      }
      .edit-shift-wrapper input[type="radio"]:checked {
        border-color: #ffffff !important;
      }
      .edit-shift-wrapper input[type="radio"]:checked::after,
      .edit-shift-wrapper input[type="radio"]:checked::before {
        background: #ffffff !important;
        border-color: #ffffff !important;
      }
      @media (max-width: 768px) {
        .edit-page-layout { flex-direction: column !important; gap: 28px !important; padding: 0 0 40px !important; }
        .two-col { grid-template-columns: 1fr !important; gap: 14px !important; }
        .chips-grid { flex-wrap: wrap !important; }
        .form-actions { flex-wrap: wrap !important; justify-content: stretch !important; }
        .form-actions button, .form-actions a { flex: 1 !important; }
      }
    </style>
    @endpush

    @php
      $startFormatted = \Carbon\Carbon::parse($shift->start_time)->format('h:i A');
      $endFormatted = \Carbon\Carbon::parse($shift->end_time)->format('h:i A');
      $rawStart = \Carbon\Carbon::parse($shift->start_time)->format('H:i');
      $rawEnd = \Carbon\Carbon::parse($shift->end_time)->format('H:i');
    @endphp

    <div class="topbar">
        <h1>Edit Custom Shift</h1>
        <div class="tools">
            <label class="search" for="q">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input id="q" type="search" placeholder="Search..." autocomplete="off">
                <kbd>/</kbd>
            </label>
            <button class="icon-btn" type="button" aria-label="Change language" title="Language">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h9M8.5 4v2M6 6c.5 3 2.5 5.5 5.5 7M12 6c-.5 3-3 5.8-7 7.5"/><path d="m13 20 3.5-8 3.5 8M14.3 17h4.4"/></svg>
            </button>
            <button class="icon-btn" type="button" aria-label="Theme" title="Theme">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/></svg>
            </button>
            <button class="icon-btn" type="button" id="bell" aria-label="Notifications" title="Notifications">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15L6 16Z"/><path d="M10 21h4"/></svg>
                <span class="dot" id="bellDot"></span>
            </button>
        </div>
    </div>

    <div class="edit-page-layout">
        <!-- Left Column: Edit Form -->
        <div class="edit-shift-wrapper">

            @if(isset($errors) && $errors->any())
                <div class="mb-5 p-3 rounded-xl bg-rose-950/70 border border-rose-500/40 text-rose-200 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('shifts.update', $shift) }}" method="POST" id="editShiftForm">
                @csrf
                @method('PUT')

                <!-- Shift Name -->
                <div class="form-section">
                    <div class="section-header">
                        <label for="shiftName" class="section-label">Shift name</label>
                        <span class="char-counter" id="nameCounter">17/40</span>
                    </div>
                    <input type="text" id="shiftName" name="shift_name" class="custom-input-box" value="{{ old('shift_name', $shift->shift_name) }}" maxlength="40" required placeholder="Shift name">
                </div>

                <!-- Timings -->
                <div class="form-section">
                    <div class="section-header" style="margin-bottom:4px;">
                        <span class="section-label">Timings</span>
                    </div>
                    <div class="two-col">
                        <div class="time-input-group" id="startGroup">
                            <label>Start time</label>
                            <div class="time-input-wrap">
                                <input type="text" id="startTimeInput" value="{{ $startFormatted }}" autocomplete="off" readonly style="cursor:pointer;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <input type="hidden" name="start_time" id="start_time" value="{{ old('start_time', $rawStart) }}">
                            <ul class="time-dropdown" id="startDropdown"></ul>
                        </div>

                        <div class="time-input-group" id="endGroup">
                            <label>End time</label>
                            <div class="time-input-wrap">
                                <input type="text" id="endTimeInput" value="{{ $endFormatted }}" autocomplete="off" readonly style="cursor:pointer;">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <input type="hidden" name="end_time" id="end_time" value="{{ old('end_time', $rawEnd) }}">
                            <ul class="time-dropdown" id="endDropdown"></ul>
                        </div>
                    </div>
                </div>

                <!-- Default Break -->
                <div class="form-section">
                    <div class="section-header">
                        <span class="section-label">Default break</span>
                    </div>
                    <input type="hidden" name="break_minutes" id="breakMinutesInput" value="{{ old('break_minutes', $shift->default_break_minutes) }}">
                    <!-- Default break chips -->
                    <div class="chips-grid" id="breakChips">
                        <button type="button" class="break-chip" data-min="0" onclick="window.setBreak(0, false)">0 min</button>
                        <button type="button" class="break-chip" data-min="15" onclick="window.setBreak(15, false)">15 min</button>
                        <button type="button" class="break-chip" data-min="30" onclick="window.setBreak(30, false)">30 min</button>
                        <button type="button" class="break-chip" data-min="45" onclick="window.setBreak(45, false)">45 min</button>
                        <button type="button" class="break-chip" data-min="60" onclick="window.setBreak(60, false)">60 min</button>
                        <button type="button" class="break-chip" data-min="90" onclick="window.setBreak(90, false)">90 min</button>
                        <input type="number" id="customBreakInput" class="break-custom-input" placeholder="Custom" min="0" max="480" oninput="window.setBreak(this.value ? parseInt(this.value) : 0, true)">
                    </div>
                </div>

                @php
                  $curVal = old('currency', $shift->currency ?: 'BDT');
                  $symbols = ['BDT' => '৳', 'USD' => '$', 'EUR' => '€', 'GBP' => '£', 'INR' => '₹'];
                  $names = ['BDT' => 'Bangladeshi Taka', 'USD' => 'US Dollar', 'EUR' => 'Euro', 'GBP' => 'British Pound', 'INR' => 'Indian Rupee'];
                  $currSym = $symbols[$curVal] ?? '৳';
                  $currNm = $names[$curVal] ?? 'Bangladeshi Taka';
                  $uProf = auth()->user()?->employeeProfile;
                @endphp

                <!-- Monthly Salary, Allowance & Deduction Row -->
                <div class="two-col" style="margin-bottom: 18px; grid-template-columns: 1fr 1fr 1fr;">
                    <div class="form-section" style="margin-bottom:0;">
                        <div class="section-header"><label class="section-label">Monthly Salary</label></div>
                        <div class="time-input-wrap" style="height: 52px;">
                            <span style="color: #ffffff; font-weight: 700; margin-right: 8px; font-size: 16px;">{{ $currSym }}</span>
                            <input type="number" step="0.01" min="0" name="basic_salary" value="{{ old('basic_salary', $uProf?->basic_salary > 0 ? $uProf->basic_salary : '') }}" placeholder="0.00" style="color:#fff; font-weight:600; font-size: 14.5px;">
                        </div>
                    </div>
                    <div class="form-section" style="margin-bottom:0;">
                        <div class="section-header"><label class="section-label">Allowance</label></div>
                        <div class="time-input-wrap" style="height: 52px;">
                            <span style="color: #ffffff; font-weight: 700; margin-right: 8px; font-size: 16px;">{{ $currSym }}</span>
                            <input type="number" step="0.01" min="0" name="allowance" value="{{ old('allowance', $uProf?->allowance > 0 ? $uProf->allowance : '') }}" placeholder="0.00" style="color:#fff; font-weight:600; font-size: 14.5px;">
                        </div>
                    </div>
                    <div class="form-section" style="margin-bottom:0;">
                        <div class="section-header"><label class="section-label">Deduction</label></div>
                        <div class="time-input-wrap" style="height: 52px;">
                            <span style="color: #ffffff; font-weight: 700; margin-right: 8px; font-size: 16px;">{{ $currSym }}</span>
                            <input type="number" step="0.01" min="0" name="deduction" value="{{ old('deduction', $uProf?->deduction > 0 ? $uProf->deduction : '') }}" placeholder="0.00" style="color:#fff; font-weight:600; font-size: 14.5px;">
                        </div>
                    </div>
                </div>

                <!-- Late Grace Period -->
                <div class="form-section" style="margin-bottom: 18px;">
                    <div class="section-header">
                        <label for="lateGraceInput" class="section-label">Late Grace Period (minutes)</label>
                    </div>
                    <div class="time-input-wrap" style="height: 52px;">
                        <input type="number" min="0" max="240" id="lateGraceInput" name="late_grace_minutes" value="{{ old('late_grace_minutes', $shift->late_grace_minutes ?? 0) }}" placeholder="0" style="color:#fff; font-weight:600; font-size: 14.5px; width:100%; background:transparent; border:0; outline:none;">
                        <span style="color:#94a3b8; font-size:12px; font-weight:600; margin-left:8px;">min</span>
                    </div>
                </div>

                <!-- Currency Row -->
                <div class="form-section" style="margin-bottom: 22px;">
                    <!-- Currency Dropdown -->
                    <div class="form-section" style="margin-bottom:0;">
                        <div class="section-header">
                            <label class="section-label">Currency</label>
                        </div>
                        <input type="hidden" name="currency" id="currencyInput" value="{{ $curVal }}">
                        <div class="currency-selector-wrap" id="currWrap">
                            <div class="currency-trigger" id="currTrigger">
                                <div class="curr-left">
                                    <div class="curr-symbol-badge" id="currActiveSymbol">{{ $currSym }}</div>
                                    <div class="curr-meta">
                                        <span class="curr-code" id="currActiveCode">{{ $curVal }}</span>
                                        <span class="curr-name" id="currActiveName">{{ $currNm }}</span>
                                    </div>
                                </div>
                                <svg class="curr-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="18 15 12 9 6 15"/></svg>
                            </div>
                            <ul class="currency-dropdown-menu" id="currDropdown">
                                @foreach(['BDT' => ['৳', 'Bangladeshi Taka'], 'USD' => ['$', 'US Dollar'], 'EUR' => ['€', 'Euro'], 'GBP' => ['£', 'British Pound'], 'INR' => ['₹', 'Indian Rupee']] as $code => $data)
                                <li class="curr-opt {{ $curVal === $code ? 'selected' : '' }}" data-code="{{ $code }}" data-symbol="{{ $data[0] }}" data-name="{{ $data[1] }}">
                                    <div class="curr-left">
                                        <div class="curr-symbol-badge">{{ $data[0] }}</div>
                                        <div class="curr-meta">
                                            <span class="curr-code">{{ $code }}</span>
                                            <span class="curr-name">{{ $data[1] }}</span>
                                        </div>
                                    </div>
                                    <svg class="curr-check" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                </div>

                <!-- Card Color Picker -->
                <div class="form-section">
                    <div class="section-header">
                        <label class="section-label">Card Color</label>
                        <span class="color-hex-tag" id="colorHexDisplay">{{ old('color_code', $shift->color_code ?: '#8b5cf6') }}</span>
                    </div>
                    <input type="hidden" name="color_code" id="colorCodeInput" value="{{ old('color_code', $shift->color_code ?: '#8b5cf6') }}">
                    <div class="color-picker-row">
                        <button type="button" class="color-preset-btn" data-color="#8b5cf6" style="background:#8b5cf6;" title="Purple"></button>
                        <button type="button" class="color-preset-btn" data-color="#3b82f6" style="background:#3b82f6;" title="Blue"></button>
                        <button type="button" class="color-preset-btn" data-color="#00d2d3" style="background:#00d2d3;" title="Cyan / Teal"></button>
                        <button type="button" class="color-preset-btn" data-color="#10b981" style="background:#10b981;" title="Emerald"></button>
                        <button type="button" class="color-preset-btn" data-color="#f59e0b" style="background:#f59e0b;" title="Amber"></button>
                        <button type="button" class="color-preset-btn" data-color="#ef4444" style="background:#ef4444;" title="Rose / Red"></button>
                        <button type="button" class="color-preset-btn" data-color="#ec4899" style="background:#ec4899;" title="Pink"></button>
                        <button type="button" class="color-preset-btn" data-color="#64748b" style="background:#64748b;" title="Slate / Grey"></button>
                        
                        <!-- Custom Color Wheel Picker -->
                        <div class="color-wheel-wrap" title="Custom color wheel">
                            <div class="color-wheel-inner"></div>
                            <input type="color" id="customColorPicker" class="color-wheel-input" value="{{ old('color_code', $shift->color_code ?: '#8b5cf6') }}">
                        </div>
                    </div>
                </div>

                <!-- Description (optional) -->
                <div class="form-section">
                    <div class="section-header">
                        <label for="shiftDesc" class="section-label">Description <span style="color:#64748b;font-weight:400;">(optional)</span></label>
                        <span class="char-counter" id="descCounter">43/120</span>
                    </div>
                    <textarea id="shiftDesc" name="description" class="desc-textarea" maxlength="120" placeholder="Early morning inventory and receiving shift">{{ old('description', $shift->description) }}</textarea>
                </div>

                <!-- Apply changes to existing schedule -->
                <fieldset class="propagation-fieldset">
                    <legend class="propagation-legend">Apply changes to existing schedule</legend>
                    <div class="space-y-1">
                        <label class="radio-label">
                            <input type="radio" name="apply_to_schedule" value="none" checked>
                            <span>Do not alter existing schedules (apply only to newly assigned shifts)</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="apply_to_schedule" value="future">
                            <span>Apply new timings & break to future dates only in active schedule</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="apply_to_schedule" value="all">
                            <span>Apply new timings & break to all dates assigned to this shift in active schedule</span>
                        </label>
                    </div>
                </fieldset>

                <!-- Actions -->
                <div class="form-actions">
                    <a href="{{ route('shifts.index') }}" class="btn-reset">Reset</a>
                    <button type="submit" class="btn-save">Save</button>
                </div>
            </form>
        </div>

        <!-- Right Column: Live Shift Preview Card -->
        <div class="preview-pane">
            <article class="preview-card" id="livePreviewCard">
                <svg class="deco" viewBox="0 0 200 560" aria-hidden="true">
                    <defs>
                        <filter id="pcf" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="7"/></filter>
                        <linearGradient id="pcr" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f6f6f9"/><stop offset=".42" stop-color="#9b9ba5"/><stop offset=".58" stop-color="#c8c8cf"/><stop offset="1" stop-color="#5a5a63"/></linearGradient>
                        <radialGradient id="pcb" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#fff"/><stop offset=".5" stop-color="#cfd2da"/><stop offset="1" stop-color="#5b5e68"/></radialGradient>
                    </defs>
                    <circle cx="-74" cy="280" r="251" fill="none" stroke-width="5" opacity=".35" filter="url(#pcf)" style="stroke:#a78bfa"/>
                    <circle cx="-74" cy="280" r="247" fill="#000" fill-opacity=".42"/>
                    <g fill="none" style="stroke:#a78bfa">
                        <circle cx="-74" cy="280" r="228" stroke-width="1.8" opacity=".55"/>
                        <circle cx="-74" cy="280" r="206" stroke-width="1.8" opacity=".55"/>
                        <circle cx="-74" cy="280" r="184" stroke-width="1.8" opacity=".6"/>
                    </g>
                    <circle cx="-74" cy="280" r="184" fill="#000" fill-opacity=".35"/>
                    <circle cx="-74" cy="280" r="250" fill="none" stroke="url(#pcr)" stroke-width="3.5"/>
                    <circle cx="-74" cy="280" r="247.5" fill="none" stroke="#000" stroke-opacity=".5" stroke-width="1"/>
                    
                    <g class="orb-cw" id="liveOrb1" style="transform-origin:-74px 280px;animation-duration:14s;">
                        <circle cx="152" cy="280" r="7" fill="#000" opacity=".4"/>
                        <circle cx="150.8" cy="277.6" r="7" fill="url(#pcb)"/>
                    </g>
                    <g class="orb-ccw" id="liveOrb2" style="transform-origin:-74px 280px;animation-duration:14s;">
                        <circle cx="132" cy="280" r="7" fill="#000" opacity=".4"/>
                        <circle cx="130.8" cy="277.6" r="7" fill="url(#pcb)"/>
                    </g>
                </svg>

                <div class="title">
                    <h2 id="liveTitle">{{ $shift->shift_name }}</h2>
                </div>

                <div class="value">
                    <b id="liveHours">7</b><span>Hours<small id="liveMins">45 Min</small></span>
                </div>

                <ul class="rows">
                    <li>Time <b id="liveTimeRange">07:00 - 15:30</b></li>
                    <li>Break <b id="liveBreak">45 Min</b></li>
                    <li id="liveIncomeRow" style="display:none;">Income <b id="liveIncome">৳0.00</b></li>
                </ul>
            </article>
        </div>
    </div>

    @push('scripts')
    <script>
      (function(){
        const nameInput = document.getElementById('shiftName');
        const nameCounter = document.getElementById('nameCounter');
        const descInput = document.getElementById('shiftDesc');
        const descCounter = document.getElementById('descCounter');

        // Live preview elements
        const liveTitle = document.getElementById('liveTitle');
        const liveDesc = document.getElementById('liveDesc');
        const liveHours = document.getElementById('liveHours');
        const liveMins = document.getElementById('liveMins');
        const liveTimeRange = document.getElementById('liveTimeRange');
        const liveBreak = document.getElementById('liveBreak');
        const liveIncomeRow = document.getElementById('liveIncomeRow');
        const liveIncome = document.getElementById('liveIncome');
        const rateInput = document.getElementById('hourlyRateInput');

        if (rateInput) {
          rateInput.addEventListener('input', recalculate);
        }
        const liveOrb1 = document.getElementById('liveOrb1');
        const liveOrb2 = document.getElementById('liveOrb2');

        function updateCounters() {
          if (nameInput && nameCounter) nameCounter.textContent = nameInput.value.length + '/40';
          if (descInput && descCounter) descCounter.textContent = descInput.value.length + '/120';
          if (liveTitle && nameInput) liveTitle.textContent = nameInput.value || 'Shift Name';
          if (liveDesc && descInput) liveDesc.textContent = descInput.value || 'Standard configured work shift';
        }
        if (nameInput) nameInput.addEventListener('input', updateCounters);
        if (descInput) descInput.addEventListener('input', updateCounters);

        function pad(n) { return String(n).padStart(2, '0'); }
        function toMinutes(t) {
          const parts = t.split(':');
          return (+parts[0]) * 60 + (+parts[1]);
        }
        function fmtHoursMins(m) {
          const h = Math.floor(m / 60);
          const rem = m % 60;
          if (h > 0 && rem > 0) return h + 'h ' + rem + 'm';
          if (h > 0) return h + 'h';
          return rem + 'm';
        }
        function fmt12(h24, min) {
          const mer = h24 >= 12 ? 'PM' : 'AM';
          const h12 = h24 % 12 || 12;
          return pad(h12) + ':' + pad(min) + ' ' + mer;
        }

        const startGroup = document.getElementById('startGroup');
        const endGroup = document.getElementById('endGroup');
        const startTimeInput = document.getElementById('startTimeInput');
        const endTimeInput = document.getElementById('endTimeInput');
        const startRaw = document.getElementById('start_time');
        const endRaw = document.getElementById('end_time');
        const startDropdown = document.getElementById('startDropdown');
        const endDropdown = document.getElementById('endDropdown');

        function buildDropdown(listEl, onSelect, currentRaw) {
          listEl.innerHTML = '';
          for (let m = 0; m < 1440; m += 15) {
            const h = Math.floor(m / 60);
            const mn = m % 60;
            const raw = pad(h) + ':' + pad(mn);
            const display = fmt12(h, mn);
            const li = document.createElement('li');
            li.textContent = display;
            if (raw === currentRaw) li.classList.add('on');
            li.addEventListener('mousedown', (e) => {
              e.preventDefault();
              onSelect(raw, display);
            });
            listEl.appendChild(li);
          }
        }

        function selectStartTime(raw, display) {
          startRaw.value = raw;
          startTimeInput.value = display;
          startGroup.classList.remove('open');
          recalculate();
          buildDropdown(startDropdown, selectStartTime, raw);
        }

        function selectEndTime(raw, display) {
          endRaw.value = raw;
          endTimeInput.value = display;
          endGroup.classList.remove('open');
          recalculate();
          buildDropdown(endDropdown, selectEndTime, raw);
        }

        buildDropdown(startDropdown, selectStartTime, startRaw.value);
        buildDropdown(endDropdown, selectEndTime, endRaw.value);

        startTimeInput.addEventListener('click', () => {
          startGroup.classList.toggle('open');
          endGroup.classList.remove('open');
          const on = startDropdown.querySelector('.on');
          if (on) startDropdown.scrollTop = on.offsetTop - 60;
        });

        endTimeInput.addEventListener('click', () => {
          endGroup.classList.toggle('open');
          startGroup.classList.remove('open');
          const on = endDropdown.querySelector('.on');
          if (on) endDropdown.scrollTop = on.offsetTop - 60;
        });

        document.addEventListener('click', (e) => {
          if (!startGroup.contains(e.target)) startGroup.classList.remove('open');
          if (!endGroup.contains(e.target)) endGroup.classList.remove('open');
        });

        // Breaks Handling
        const breakInput = document.getElementById('breakMinutesInput');
        const chips = document.querySelectorAll('.break-chip');
        const customInput = document.getElementById('customBreakInput');
        let currentBreak = parseInt(breakInput ? breakInput.value : 0) || 0;

        window.setBreak = function(mins, isCustom) {
          mins = parseInt(mins) || 0;
          currentBreak = mins;
          if (breakInput) breakInput.value = mins;

          chips.forEach(c => {
            const val = parseInt(c.dataset.min);
            c.classList.toggle('active', !isCustom && val === mins);
          });

          if (!isCustom && customInput) {
            customInput.value = '';
          }

          recalculate();
        };

        chips.forEach(c => {
          c.onclick = function(e) {
            if (e) e.preventDefault();
            const minVal = parseInt(this.getAttribute('data-min'));
            window.setBreak(minVal, false);
          };
        });

        if (customInput) {
          customInput.addEventListener('input', () => {
            const val = parseInt(customInput.value);
            if (!isNaN(val) && val >= 0) {
              setBreak(Math.min(480, val), true);
            } else if (customInput.value === '') {
              setBreak(0, true);
            }
          });
        }

        const initialBreak = parseInt(breakInput ? breakInput.value : 0) || 0;
        const presetValues = [0, 15, 30, 45, 60, 90];
        if (presetValues.includes(initialBreak)) {
          setBreak(initialBreak, false);
        } else {
          if (customInput) customInput.value = initialBreak;
          setBreak(initialBreak, true);
        }

        // Currency Dropdown Handling
        const currWrap = document.getElementById('currWrap');
        const currTrigger = document.getElementById('currTrigger');
        const currActiveSymbol = document.getElementById('currActiveSymbol');
        const currActiveCode = document.getElementById('currActiveCode');
        const currActiveName = document.getElementById('currActiveName');
        const currInput = document.getElementById('currencyInput');
        const rateSymbolPrefix = document.getElementById('rateSymbolPrefix');
        const currOptions = document.querySelectorAll('.curr-opt');
        let currentCurrencySymbol = (currActiveSymbol ? currActiveSymbol.textContent.trim() : '৳') || '৳';

        if (currTrigger && currWrap) {
          currTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            currWrap.classList.toggle('open');
          });

          document.addEventListener('click', (e) => {
            if (!currWrap.contains(e.target)) {
              currWrap.classList.remove('open');
            }
          });

          currOptions.forEach(opt => {
            opt.addEventListener('click', () => {
              const code = opt.getAttribute('data-code');
              const symbol = opt.getAttribute('data-symbol');
              const name = opt.getAttribute('data-name');

              currOptions.forEach(o => o.classList.remove('selected'));
              opt.classList.add('selected');

              currActiveSymbol.textContent = symbol;
              currActiveCode.textContent = code;
              currActiveName.textContent = name;
              currInput.value = code;
              if (rateSymbolPrefix) rateSymbolPrefix.textContent = symbol;
              currentCurrencySymbol = symbol;

              currWrap.classList.remove('open');
              recalculate();
            });
          });
        }

        // Color Picker Handling
        const colorInput = document.getElementById('colorCodeInput');
        const colorHexDisplay = document.getElementById('colorHexDisplay');
        const customColorPicker = document.getElementById('customColorPicker');
        const colorPresetBtns = document.querySelectorAll('.color-preset-btn');
        const livePreviewCard = document.getElementById('livePreviewCard');

        // Color palettes map
        const COLOR_THEMES = {
          '#8b5cf6': { glow: '#4b3b98', chip: '#8b5cf6', accent: '#a78bfa' },
          '#3b82f6': { glow: '#0e4d8a', chip: '#1479c9', accent: '#3da2ff' },
          '#00d2d3': { glow: '#07595b', chip: '#00a8a9', accent: '#00d2d3' },
          '#10b981': { glow: '#064e3b', chip: '#059669', accent: '#34d399' },
          '#f59e0b': { glow: '#78350f', chip: '#d97706', accent: '#fbbf24' },
          '#ef4444': { glow: '#7f1d1d', chip: '#dc2626', accent: '#f87171' },
          '#ec4899': { glow: '#701a47', chip: '#db2777', accent: '#f472b6' },
          '#64748b': { glow: '#334155', chip: '#475569', accent: '#94a3b8' }
        };

        function hexToRgb(hex) {
          let c = hex.replace('#', '');
          if (c.length === 3) c = c.split('').map(x => x + x).join('');
          const num = parseInt(c, 16);
          return { r: (num >> 16) & 255, g: (num >> 8) & 255, b: num & 255 };
        }

        function shade(hex, percent) {
          const rgb = hexToRgb(hex);
          const factor = 1 + percent;
          const r = Math.min(255, Math.max(0, Math.round(rgb.r * factor)));
          const g = Math.min(255, Math.max(0, Math.round(rgb.g * factor)));
          const b = Math.min(255, Math.max(0, Math.round(rgb.b * factor)));
          return '#' + [r, g, b].map(x => x.toString(16).padStart(2, '0')).join('');
        }

        function applyCardColor(hex) {
          if (!hex) return;
          const cleanHex = hex.toLowerCase();
          if (colorInput) colorInput.value = hex;
          if (colorHexDisplay) colorHexDisplay.textContent = hex.toUpperCase();
          if (customColorPicker) customColorPicker.value = hex;

          colorPresetBtns.forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-color').toLowerCase() === cleanHex);
          });

          let theme = COLOR_THEMES[cleanHex];
          if (!theme) {
            theme = {
              glow: shade(hex, -0.65), // deep dark base glow
              chip: shade(hex, -0.2),
              accent: hex
            };
          }

          if (livePreviewCard) {
            livePreviewCard.style.setProperty('--glow', theme.glow);
            livePreviewCard.style.setProperty('--accent', theme.accent);
            livePreviewCard.style.setProperty('--chip', theme.chip);

            const decoArcs = livePreviewCard.querySelectorAll('.deco g[fill="none"]');
            decoArcs.forEach(g => { g.style.stroke = theme.accent; });
            const decoGlowCircle = livePreviewCard.querySelector('.deco circle[filter]');
            if (decoGlowCircle) decoGlowCircle.style.stroke = theme.accent;
          }
        }

        colorPresetBtns.forEach(btn => {
          btn.addEventListener('click', () => {
            applyCardColor(btn.getAttribute('data-color'));
          });
        });

        if (customColorPicker) {
          customColorPicker.addEventListener('input', (e) => {
            applyCardColor(e.target.value);
          });
        }

        applyCardColor(colorInput ? colorInput.value : '#8b5cf6');

        // Summary Calculations & Live Preview Update
        const summaryTotal = document.getElementById('summaryTotal');
        const summaryBreak = document.getElementById('summaryBreak');
        const summaryNet = document.getElementById('summaryNet');

        function recalculate() {
          const sMin = toMinutes(startRaw.value || '07:00');
          const eMin = toMinutes(endRaw.value || '15:30');
          let gross = eMin - sMin;
          if (gross <= 0) gross += 1440;
          const net = Math.max(0, gross - currentBreak);

          if (summaryTotal) summaryTotal.textContent = fmtHoursMins(gross);
          if (summaryBreak) summaryBreak.textContent = currentBreak + 'm';
          if (summaryNet) summaryNet.textContent = fmtHoursMins(net);

          // Update right-hand live card
          const netHours = Math.floor(net / 60);
          const netMinutes = net % 60;
          if (liveHours) liveHours.textContent = netHours;
          if (liveMins) liveMins.textContent = netMinutes > 0 ? (netMinutes + ' Min') : '';
          if (liveTimeRange) liveTimeRange.textContent = (startRaw.value || '07:00') + ' - ' + (endRaw.value || '15:30');
          if (liveBreak) liveBreak.textContent = currentBreak + ' Min';

          // Income calculation
          const rate = rateInput ? parseFloat(rateInput.value) : 0;
          if (rate > 0 && liveIncomeRow && liveIncome) {
            const earned = (net / 60) * rate;
            liveIncome.textContent = currentCurrencySymbol + earned.toFixed(2);
            liveIncomeRow.style.display = 'flex';
          } else if (liveIncomeRow) {
            liveIncomeRow.style.display = 'none';
          }

          // Sync orbit speed with hours
          const dur = Math.max(8, (net / 60) * 2);
          if (liveOrb1) liveOrb1.style.animationDuration = dur + 's';
          if (liveOrb2) liveOrb2.style.animationDuration = dur + 's';
        }

        updateCounters();
        recalculate();
      })();
    </script>
    @endpush
</x-layouts.app>
