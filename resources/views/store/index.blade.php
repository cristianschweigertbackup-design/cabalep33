@extends('layouts.app')

@section('title', 'Loja')

@push('styles')

    <style>
        .account-wrap {

            display: grid;

            grid-template-columns: 280px minmax(0, 1fr);

            gap: 22px;

        }

        @media (max-width: 1080px) {

            .account-wrap {

                grid-template-columns: 1fr;

            }

        }

        .account-sidebar {

            background: linear-gradient(180deg, rgba(20, 12, 8, .95), rgba(12, 7, 4, .92));

            border: 1px solid rgba(255, 180, 50, .18);

            border-radius: 24px;

            padding: 24px;

            position: sticky;

            top: 120px;

            height: fit-content;

            box-shadow: 0 35px 65px rgba(5, 3, 1, .65);

            color: #ffedd4;

        }

        @media (max-width: 1080px) {

            .account-sidebar {

                position: relative;

                top: auto;

            }

        }

        .account-profile {

            display: flex;

            gap: 14px;

            align-items: center;

            margin-bottom: 18px;

        }

        .account-profile img {

            width: 56px;

            height: 56px;

            border-radius: 16px;

            border: 1px solid rgba(255, 180, 50, .25);

            box-shadow: 0 0 18px rgba(255, 138, 76, .35);

        }

        .account-profile span {

            text-transform: uppercase;

            letter-spacing: .24em;

            font-size: 10px;

            color: rgba(255, 207, 145, .8);

            display: block;

        }

        .account-profile h2 {

            margin: 4px 0 2px;

            font-size: 22px;

            color: #fff7e6;

        }

        .account-profile small {

            color: #e0c7ac;

        }

        .account-nav {

            display: flex;

            flex-direction: column;

            gap: 6px;

            margin-bottom: 20px;

        }

        .account-nav-label {

            text-transform: uppercase;

            font-size: 10px;

            letter-spacing: .28em;

            color: #ffce83;

            margin: 18px 0 8px;

        }

        .account-nav a,

        .account-nav button {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 12px;

            padding: 10px 14px;

            border-radius: 14px;

            border: 1px solid rgba(255, 180, 50, .2);

            background: rgba(255, 138, 76, .08);

            color: #ffe8cf;

            text-decoration: none;

            font-size: 13px;

            letter-spacing: .08em;

            transition: .25s;

            cursor: pointer;

        }

        .account-nav a::after {

            content: "";

            width: 6px;

            height: 6px;

            border-radius: 50%;

            background: linear-gradient(120deg, #ffb347, #f97316);

            box-shadow: 0 0 12px rgba(255, 179, 71, .55);

        }

        .account-nav button {

            border: 1px solid rgba(255, 180, 50, .3);

            background: rgba(255, 138, 76, .12);

        }

        .account-nav button::after {

            content: "\25BE";

            font-size: .9rem;

            color: rgba(255, 230, 200, .9);

            transition: transform .2s ease;

        }

        .account-nav button.active::after {

            transform: rotate(180deg);

        }

        .account-nav-item {

            display: flex;

            flex-direction: column;

            gap: 6px;

            width: 100%;

        }

        .account-nav a:hover,

        .account-nav a.active,

        .account-nav button:hover,

        .account-nav button.active {

            border-color: rgba(255, 219, 170, .9);

            background: rgba(255, 138, 76, .2);

            color: #fff;

            box-shadow: 0 0 18px rgba(255, 195, 138, .35);

        }

        .account-nav-sub {

            display: none;

            flex-direction: column;

            gap: 4px;

            margin: 6px 0 12px 16px;

        }

        .account-nav-sub.is-open {

            display: flex;

        }

        .account-nav-sub a {

            border-radius: 10px;

            border: 1px dashed rgba(255, 180, 50, .25);

            background: rgba(0, 0, 0, .25);

            font-size: 11px;

            letter-spacing: .14em;

            padding: 6px 10px;

            text-transform: uppercase;

            color: rgba(255, 236, 211, .85);

            justify-content: space-between;

        }

        .account-nav-sub a.active,

        .account-nav-sub a:hover {

            border-style: solid;

            border-color: rgba(255, 219, 170, .8);

            color: #fff;

            background: rgba(255, 138, 76, .3);

        }

        .account-nav a,

        .account-nav button {

            width: 100%;

            text-align: left;

            appearance: none;

        }

        .account-nav button {

            border: 1px solid rgba(255, 180, 50, .3);

            background: rgba(255, 138, 76, .12);

        }

        .account-nav button::after {

            content: "\25BE";

            font-size: .9rem;

            color: rgba(255, 230, 200, .9);

        }

        .account-nav-item {

            display: flex;

            flex-direction: column;

            gap: 6px;

            width: 100%;

        }

        .account-nav-sub {

            display: none;

        }

        .account-nav-sub.is-open {

            display: flex;

        }

        .logout-btn {

            width: 100%;

            margin-top: 18px;

            background: linear-gradient(120deg, #ff8a3c, #de3e1f);

            border: none;

            color: #fff;

            font-weight: 700;

            letter-spacing: .18em;

            text-transform: uppercase;

            padding: 12px 16px;

            border-radius: 12px;

            cursor: pointer;

            transition: .25s;

            box-shadow: 0 12px 24px rgba(222, 62, 31, .35);

        }

        .logout-btn:hover {

            filter: brightness(1.05);

        }

        .account-main {

            display: flex;

            flex-direction: column;

            gap: 24px;

        }

        .store-hero {

            border-radius: 28px;

            border: 1px solid rgba(255, 184, 76, .25);

            background: radial-gradient(circle at top left, rgba(255, 195, 130, .18), rgba(7, 5, 3, .9));

            padding: 28px 32px;

            margin-bottom: 28px;

            box-shadow: 0 30px 65px rgba(0, 0, 0, .55);

            position: relative;

            overflow: hidden;

        }

        .store-hero::after {

            content: "";

            position: absolute;

            inset: 0;

            background: url('{{ asset('images/slider-bg.jpg') }}') right center/cover no-repeat;

            opacity: .08;

        }

        .store-hero-content {

            position: relative;

            z-index: 1;

            display: flex;

            flex-wrap: wrap;

            gap: 18px;

            color: #fff4e3;

            align-items: center;

            justify-content: space-between;

        }

        .store-hero h1 {

            font-size: 2.1rem;

            margin-bottom: 6px;

            color: #fff7eb;

        }

        .store-hero p {

            margin: 0;

            color: rgba(255, 242, 226, .78);

            max-width: 520px;

        }

        .store-pulse {

            display: inline-flex;

            gap: 12px;

            padding: 10px 18px;

            border-radius: 999px;

            border: 1px solid rgba(255, 195, 90, .35);

            background: rgba(0, 0, 0, .25);

            text-transform: uppercase;

            letter-spacing: .28em;

            font-size: .7rem;

            color: #ffd9ab;

        }

        .store-layout {

            display: flex;

            flex-direction: column;

            gap: 24px;

        }

        .store-main {

            display: flex;

            flex-direction: column;

            gap: 20px;

        }

        .store-filter-panel {

            border-radius: 24px;

            border: 1px solid rgba(255, 195, 120, .18);

            background: rgba(11, 8, 6, .95);

            padding: 20px;

            box-shadow: 0 20px 36px rgba(0, 0, 0, .45);

            display: flex;

            flex-direction: column;

            gap: 14px;

        }

        .store-filter-panel label {

            font-size: .8rem;

            text-transform: uppercase;

            letter-spacing: .18em;

            color: rgba(255, 238, 211, .8);

        }

        .store-filter-panel input,

        .store-filter-panel select {

            border-radius: 14px;

            border: 1px solid rgba(255, 195, 120, .2);

            background: rgba(14, 10, 6, .85);

            padding: 10px 12px;

            color: #fff6e8;

            font-size: .95rem;

            box-shadow: inset 0 0 0 1px rgba(0, 0, 0, .4);

        }

        .store-filter-actions {

            display: flex;

            gap: 10px;

            flex-wrap: wrap;

        }

        .store-filter-actions button,

        .store-filter-actions a {

            flex: 1;

            border-radius: 14px;

            border: none;

            padding: 10px 14px;

            text-transform: uppercase;

            letter-spacing: .16em;

            font-size: .7rem;

            font-weight: 700;

            text-align: center;

            cursor: pointer;

            text-decoration: none;

        }

        .store-filter-actions button {

            background: linear-gradient(120deg, #fbbf24, #f97316);

            color: #1b0e05;

            box-shadow: 0 18px 32px rgba(249, 115, 22, .35);

        }

        .store-filter-actions a {

            background: rgba(0, 0, 0, .25);

            color: #ffe5c2;

            border: 1px solid rgba(255, 195, 120, .2);

        }

        .store-categories-panel {

            border-radius: 24px;

            border: 1px solid rgba(255, 195, 120, .18);

            background: rgba(12, 9, 6, .94);

            padding: 18px;

            position: sticky;

            top: 130px;

            box-shadow: 0 18px 36px rgba(0, 0, 0, .45);

        }

        .store-categories-panel h3 {

            margin: 0 0 14px;

            font-size: .95rem;

            letter-spacing: .22em;

            text-transform: uppercase;

            color: #ffdfb6;

        }

        .store-categories {

            display: flex;

            flex-direction: column;

            gap: 10px;

        }

        .store-info-card {

            border-radius: 20px;

            border: 1px solid rgba(255, 195, 120, .15);

            background: rgba(10, 7, 5, .9);

            padding: 18px;

            color: #ffe9cf;

            box-shadow: 0 15px 32px rgba(0, 0, 0, .4);

            font-size: .9rem;

            line-height: 1.5;

        }

        .store-info-card h4 {

            margin: 0 0 8px;

            text-transform: uppercase;

            letter-spacing: .2em;

            font-size: .78rem;

            color: #ffd9b0;

        }

        .store-info-card a {

            color: #93c5fd;

            text-decoration: underline;

        }

        .store-categories a {

            padding: 10px 14px;

            border-radius: 16px;

            border: 1px solid rgba(255, 195, 120, .2);

            color: #ffe4c0;

            font-size: .9rem;

            background: rgba(0, 0, 0, .35);

            text-decoration: none;

            transition: all .2s ease;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        .store-categories a span {

            color: #ffb347;

            font-size: .78rem;

        }

        .store-categories a.active,

        .store-categories a:hover {

            border-color: rgba(255, 195, 120, .6);

            background: rgba(255, 188, 96, .15);

        }

        .store-items-panel {

            border-radius: 24px;

            border: 1px solid rgba(255, 195, 120, .15);

            background: rgba(10, 7, 5, .88);

            padding: 22px;

            box-shadow: 0 18px 36px rgba(0, 0, 0, .4);

        }

        .store-items {

            display: grid;

            grid-template-columns: repeat(3, minmax(0, 1fr));

            gap: 24px;

        }

        @media (max-width: 1100px) {

            .store-items {

                grid-template-columns: repeat(2, minmax(0, 1fr));

            }

        }

        @media (max-width: 640px) {

            .store-items {

                grid-template-columns: repeat(1, minmax(0, 1fr));

            }

        }

        .store-card {

            position: relative;

            border-radius: 2px;

            border: 1px solid rgba(255, 184, 92, .32);

            background: radial-gradient(circle at top right, rgba(255, 172, 94, .12), rgba(7, 5, 3, .95));

            padding: 24px;

            display: flex;

            flex-direction: column;

            gap: 18px;

            min-height: 360px;

            overflow: hidden;

            box-shadow: 0 28px 60px rgba(0, 0, 0, .55);

            transition: border-color .35s ease;

        }

        .store-card::before {

            content: "";

            position: absolute;

            inset: 0;

            border-radius: inherit;

            background: linear-gradient(120deg, rgba(255, 200, 124, .08), transparent 55%);

            pointer-events: none;

        }

        .store-card>* {

            position: relative;

            z-index: 1;

        }

        .store-card-top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 10px;

        }

        .store-card-chip {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            padding: 6px 14px;

            border-radius: 2px;

            border: 1px solid rgba(255, 214, 180, .4);

            text-transform: uppercase;

            letter-spacing: .22em;

            font-size: .65rem;

            color: #ffe9ca;

            white-space: nowrap;

        }

        .store-card-chip.subtle {

            border-color: rgba(255, 214, 180, .2);

            color: rgba(255, 233, 202, .7);

        }

        .store-card-media {

            border-radius: 2px;

            border: 1px solid rgba(255, 195, 120, .18);

            background: rgba(0, 0, 0, .4);

            min-height: 220px;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

        }

        .store-card-media img {

            max-width: 85%;

            max-height: 190px;

            object-fit: contain;

            filter: drop-shadow(0 12px 18px rgba(0, 0, 0, .45));

            transition: none;

            border-radius: 6px;

        }

        .store-card-body {

            display: flex;

            flex-direction: column;

            gap: 6px;

            align-items: center;

            text-align: center;

        }

        .store-card-body h3 {

            margin: 0;

            font-size: 1.28rem;

            color: #fff7eb;

            line-height: 1.2;

            min-height: calc(2 * 1.2rem);

            max-height: calc(2 * 1.2rem);

            text-align: center;

        }

        .store-card-body p {

            margin: 4px 0 0;

            color: rgba(255, 242, 226, .78);

            font-size: .92rem;

        }

        .store-card-detail-link {

            width: 100%;

            text-align: center;

            margin: 18px auto 6px;

        }

        .store-card-detail-link__trigger {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            font-size: .72rem;

            letter-spacing: .25em;

            text-transform: uppercase;

            color: #ffd07c;

            text-decoration: none;

            cursor: pointer;

            border: none;

            background: none;

            padding: 0;

        }

        .store-card-detail-link__trigger:hover,

        .store-card-detail-link__trigger:focus-visible {

            color: #fff;

        }

        .store-detail-modal {

            position: fixed;

            inset: 0;

            display: none;

            align-items: center;

            justify-content: center;

            z-index: 10005;

            opacity: 0;

            transition: opacity .35s ease;

        }

        .store-detail-modal.is-open {

            display: flex;

            opacity: 1;

        }

        .store-detail-modal__backdrop {

            position: absolute;

            inset: 0;

            background: rgba(0, 0, 0, .75);

            backdrop-filter: blur(6px);

        }

        .store-detail-modal__panel {

            position: relative;

            width: min(520px, 90%);

            background: linear-gradient(135deg, rgba(18, 13, 10, .95), rgba(8, 5, 3, .98));

            border: 1px solid rgba(255, 195, 120, .25);

            border-radius: 18px;

            padding: 24px;

            box-shadow: 0 25px 55px rgba(0, 0, 0, .65);

            color: #fcedd9;

            overflow: auto;

            transform: translateY(20px) scale(.98);

            opacity: 0;

            transition:

                transform .35s cubic-bezier(0.16, 1, 0.3, 1),

                opacity .35s ease;

        }

        .store-detail-modal.is-open .store-detail-modal__panel {

            transform: translateY(0) scale(1);

            opacity: 1;

        }

        .store-detail-modal__close-link {

            position: absolute;

            top: 12px;

            right: 12px;

            padding: 0;

            border: 0;

            background: none;

            font-size: 1.4rem;

            letter-spacing: .25em;

            text-transform: uppercase;

            color: #ffd07c;

            cursor: pointer;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            text-decoration: none;

        }

        .store-detail-modal__close-link:hover,

        .store-detail-modal__close-link:focus-visible {

            color: #fff;

        }

        .store-detail-modal__body {

            border: 1px solid rgba(255, 255, 255, .8);

            border-radius: 0;

            padding: 18px;

            background: rgba(255, 255, 255, .02);

            margin-top: 14px;

            display: flex;

            flex-direction: column;

            gap: 12px;

        }

        .store-detail-modal__image {

            width: 80px;

            height: 80px;

            border-radius: 12px;

            margin: 18px auto 16px;

            object-fit: cover;

            border: 1px solid rgba(255, 255, 255, .1);

            display: block;

        }

        .store-detail-modal__content {

            margin-top: 0;

        }

        .store-detail-modal__row {

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        .store-detail-modal__label {

            letter-spacing: .2em;

            font-size: .65rem;

            color: rgba(255, 229, 204, .8);

        }

        .store-detail-modal__description {

            line-height: 1.6;

            color: inherit;

        }

        .store-detail-modal__icons {

            display: flex;

            gap: 6px;

            flex-wrap: wrap;

        }

        .store-card-price-wrap {

            margin-top: 14px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 14px;

            flex-wrap: wrap;

        }

        .store-card-price-info span {

            text-transform: uppercase;

            letter-spacing: .24em;

            font-size: .62rem;

            color: rgba(255, 233, 202, .65);

            display: block;

        }

        .store-card-price-info strong {

            font-size: 1.6rem;

            font-weight: 600;

            color: #ffd48c;

        }

        .store-card-pill {

            border-radius: 2px;

            padding: 8px 14px;

            background: rgba(255, 201, 125, .14);

            border: 1px solid rgba(255, 201, 125, .35);

            text-transform: uppercase;

            letter-spacing: .18em;

            font-size: .62rem;

            color: #ffd9b3;

        }

        .store-badges {

            display: flex;

            gap: 6px;

            flex-wrap: wrap;

        }

        .store-badge {

            border-radius: 10px;

            padding: 4px 10px;

            font-size: .72rem;

            text-transform: uppercase;

            letter-spacing: .1em;

            border: 1px solid rgba(255, 195, 120, .3);

            color: #ffdfb8;

        }

        .store-badge.danger {
            border-color: rgba(248, 113, 113, .5);
            color: #fecaca;
        }

        .qty-control { display: inline-flex; align-items: center; border-radius: 10px; border: 1px solid rgb(0 0 0 / 18%); overflow: hidden; gap: 4px; padding: 2px 4px; }

        .qty-control input { width: 32px; border: none; background: rgb(0 0 0 / 0%); color: #000000a8;     min-width: 0px; font-weight: 600; font-size: .9rem; padding: 4px 2px; appearance: textfield; }

        .qty-control input::-webkit-outer-spin-button,
        .qty-control input::-webkit-inner-spin-button { margin: 0; appearance: none; }

        .qty-control button { width: 26px; border: none; background: transparent; color: #2f2f36; font-size: 1.1rem; cursor: pointer; height: 100%; padding: 0; }

        .qty-input {
            background: rgba(0, 0, 0, 0.6);
            border: none;
            color: #eadcd2;
            padding: 0 12px;
            height: 32px;
            position: relative;
            font-size: 13px;
        }

        form.store-card-actions {

            margin-top: auto;

            padding-top: 14px;

            border-top: 1px solid rgba(255, 195, 120, .16);

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 8px;

            flex-wrap: wrap;

        }

        .store-card-meta {

            display: flex;

            flex-direction: column;

            min-width: 140px;

            text-transform: uppercase;

            letter-spacing: .18em;

            font-size: .62rem;

            color: rgba(255, 233, 202, .65);

        }

        .store-card-meta strong {

            font-size: .92rem;

            letter-spacing: .08em;

            color: #ffe2ba;

        }

        .store-force-icons {

            display: flex;

            gap: 8px;

            margin-top: 8px;

            align-items: center;

            justify-content: center;

            min-height: 50px;

        }

        .store-force-icon {

            width: 40px;

            height: 40px;
            border-radius: 6px;

            border: 1px solid rgba(255, 255, 255, .35);

            background-image: url('{{ asset('images/icons/forces.png') }}');

            background-repeat: no-repeat;

            background-size: auto;

            box-shadow: inset 0 0 10px rgba(0, 0, 0, .45);

        }

        .store-card-btn {

            flex: 1;

            min-width: 180px;

            border-radius: 2px;

            border: none;

            padding: 14px 22px;

            text-transform: uppercase;

            letter-spacing: .2em;

            font-size: .7rem;

            font-weight: 700;

            background: linear-gradient(115deg, #fbbf24, #f97316);

            color: #1b0c05;

            cursor: pointer;

            box-shadow: 0 20px 36px rgba(249, 115, 22, .35);

            transition: transform .25s ease, box-shadow .25s ease;

        }

        .store-card-btn:hover {

            transform: translateY(-2px);

            box-shadow: 0 24px 40px rgba(249, 115, 22, .35);

        }

        .store-toolbar {

            margin: 0 0 18px;

            display: flex;

            flex-wrap: wrap;

            justify-content: space-between;

            align-items: center;

            gap: 14px;

            border-radius: 18px;

            border: 1px solid rgba(255, 195, 120, .18);

            background: rgba(15, 11, 7, .9);

            padding: 16px 18px;

            box-shadow: 0 18px 32px rgba(0, 0, 0, .35);

        }

        .store-toolbar-info {

            color: #ffe7c5;

            font-size: .9rem;

        }

        .store-cart-button {

            width: 100%;

            padding: 12px 16px;

            border-radius: 10px;

            text-transform: uppercase;

            letter-spacing: .18em;

            font-size: .72rem;

            font-weight: 700;

            border: none;

            background: linear-gradient(120deg, #fbbf24, #fb923c);

            color: #1a0c06;

            box-shadow: 0 16px 30px rgba(251, 146, 60, .3);

            text-decoration: none;

            display: inline-flex;

            align-items: center;

            gap: 10px;

            justify-content: center;

        }

        .store-cart-button.disabled {

            opacity: .45;

            pointer-events: none;

            box-shadow: none;

        }

        .store-cart-button__icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            font-size: 14px;
        }

        .store-cart-button__label {
            font-size: .72rem;
            font-weight: 700;
        }

        .cart-swal-popup {

            background: transparent;

            padding: 0 !important;

        }

        .cart-swal {
            position: relative;
            width: min(2800px, calc(100% - 32px));
            padding: 28px;
            border-radius: 22px;
            border: 1px solid rgba(255, 195, 120, .3);
            background: radial-gradient(circle at top, rgb(255 255 255), rgb(214 188 138));
            box-shadow: 0 50px 90px rgba(0, 0, 0, .82);
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            align-items: stretch;
        }

        .cart-swal-close {
            position: absolute;
            top: 12px;
            right: 12px;
            border: none;
            background: none;
            padding: 0;
            cursor: pointer;
            transition: transform .2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            line-height: 0;
            outline: none;
            box-shadow: none;
        }

        .cart-swal-close:focus,
        .cart-swal-close:focus-visible {
            outline: none;
            box-shadow: none;
        }

        .cart-swal-close:hover {
            transform: scale(1.05);
        }

        .cart-swal-close img {
            width: 32px;
            height: 32px;
            display: block;
            box-shadow: none;
        }

        @media (max-width: 900px) {

            .cart-swal {

                grid-template-columns: 1fr;

            }

        }

        .cart-swal-left {

            display: flex;

            flex-direction: column;

            gap: 14px;

        }

.cart-swal-right {

    display: none;

    flex-direction: column;

    gap: 14px;

        }

        .cart-swal-heading {

            display: flex;

            gap: 8px;

            align-items: center;

            padding-bottom: 12px;

            border-bottom: 1px solid rgba(255, 195, 120, .25);

        }

        .cart-swal-icon {

            width: 64px;

            height: 64px;

            border-radius: 6px;

            background: rgba(255, 195, 120, .08);

            border: 1px solid rgba(255, 195, 120, .25);

            display: inline-flex;

            align-items: center;

            justify-content: center;

            font-size: 1.7rem;

            color: #fbbf24;

            box-shadow: inset 0 0 20px rgba(251, 146, 60, .3);

        }

        .cart-swal-icon img {

            max-width: 100%;

            max-height: 100%;

            object-fit: contain;

        }

        .cart-swal-heading h3 {

            margin: 0;

            font-size: 1.45rem;

            color: #fff7eb;

        }

        .cart-swal-heading p {

            margin: 2px 0 0;

            color: rgba(255, 245, 230, .75);

            font-size: .88rem;

        }

        .cart-filter-form {

            display: grid;

            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));

            gap: 14px;

            margin-bottom: 18px;

            padding: 18px;

            border-radius: 18px;

            border: 1px solid rgba(255, 195, 120, .25);

            background: rgba(255, 255, 255, .4);

        }

        .cart-filter-field {

            display: flex;

            flex-direction: column;

            gap: 6px;

        }

        .cart-filter-field label {

            text-transform: uppercase;

            letter-spacing: .18em;

            font-size: .65rem;

            color: #2f1709;

        }

        .cart-filter-field input,

        .cart-filter-field select {

            border-radius: 12px;

            border: 1px solid rgba(47, 23, 9, .25);

            background: rgba(255, 255, 255, .8);

            padding: 10px 12px;

            font-size: .9rem;

            color: #1f120c;

        }

        .cart-filter-field input:focus,

        .cart-filter-field select:focus {

            outline: none;

            border-color: rgba(255, 143, 64, .8);

            box-shadow: 0 0 0 2px rgba(255, 143, 64, .25);

        }

        .cart-filter-actions {

            display: flex;

            gap: 10px;

            align-items: center;

            justify-content: flex-start;

        }

        .cart-filter-actions button {

            border: none;

            border-radius: 12px;

            background: linear-gradient(120deg, #ea8a2f, #d35c15);

            color: #fff;

            text-transform: uppercase;

            letter-spacing: .16em;

            font-weight: 700;

            padding: 12px 18px;

            cursor: pointer;

            box-shadow: 0 12px 24px rgba(211, 92, 21, .35);

        }

        .cart-filter-actions a {

            text-transform: uppercase;

            letter-spacing: .14em;

            font-size: .7rem;

            color: #1f120c;

            text-decoration: none;

        }

        .cart-swal .cart-lines {

            display: flex;

            flex-direction: column;

            gap: 10px;

            max-height: 420px;

            overflow-y: auto;

            padding-right: 8px;

        }

        .cart-swal .cart-line {
            border-radius: 14px;
            padding: 2px 4px;
            display: grid;
            grid-template-columns: 56px minmax(0, 1fr) minmax(110px, max-content);
            grid-template-rows: auto auto;
            column-gap: 12px;
            row-gap: 6px;
            align-items: center;
        }

        .cart-swal .cart-line.cart-line-removing {

            opacity: .45;

            pointer-events: none;

        }

        .cart-swal .cart-line-thumb {

            width: 44px;

            height: 44px;

            border-radius: 10px;

            border: 1px solid rgba(255, 195, 120, .32);

            background: rgba(18, 13, 9, .94);

            display: flex;

            align-items: center;

            justify-content: center;

        }

        .cart-swal .cart-line-thumb img {

            max-width: 66px;

            max-height: 44px;

            object-fit: contain;

        }

        .cart-swal .cart-line-body {

            display: contents;

        }

        .cart-swal .cart-line-info {

            display: flex;

            flex-direction: column;

            align-items: flex-start;

            gap: 4px;

            min-width: 0;

        }

        .cart-swal .cart-line-info h4 {

            margin: 0;

            color: #000000;

            font-size: .9rem;

            white-space: normal;

        }

        .cart-swal .cart-line-info p {

            margin: 0;

            color: rgba(255, 242, 226, .9);

            font-size: .78rem;

            white-space: normal;

        }

        .cart-swal .cart-line form {

            display: flex;

            gap: 6px;

            align-items: center;

            flex-wrap: nowrap;

            justify-content: flex-end;

        }

        .cart-swal .qty-control button { width: 26px; border: none; background: rgba(255, 195, 120, .12); color: #ffb347; font-size: 1.1rem; cursor: pointer; height: 100%; }

        .cart-swal .qty-control button[data-trash="true"] {

            background: transparent;

            box-shadow: none;

        }

        .cart-swal .qty-control button[data-trash="true"] .qty-btn-icon {

            transform: scale(1.05);

        }

        .cart-swal .qty-btn-icon { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; }

        .cart-swal .qty-btn-icon svg { width: 24px; height: 24px; display: block; }

        .cart-swal .qty-control button:not([data-trash="true"]) .qty-btn-icon svg {

            color: #3a3a3a;

            stroke: currentColor;

        }

        /* Cart modal overrides for a clean single-row list */
        .cart-swal .cart-lines {

            gap: 10px;

            max-height: 420px;

            padding-right: 8px;

        }

        .cart-swal .cart-line {

            border-radius: 12px;

            padding: 2px 4px;

            display: grid;

            grid-template-columns: 56px minmax(0, 1fr) auto minmax(110px, max-content);

            column-gap: 12px;

            row-gap: 4px;

            align-items: center;


        }

        .cart-swal .cart-line-thumb {

            width: 44px;

            height: 44px;

            border-radius: 10px;

        }

        .cart-swal .cart-line-thumb img {

            max-width: 44px;

            max-height: 44px;

        }

        .cart-swal .cart-line-body {

            display: contents;

        }

        .cart-swal .cart-line-info {

            display: flex;

            flex-direction: column;

            align-items: flex-start;

            gap: 4px;

            min-width: 0;

        }

        .cart-swal .cart-line-info h4 {

            margin: 0;

            color: #000000ff;

            font-size: .9rem;

            white-space: normal;

        }

        .cart-swal .cart-line-info p {

            margin: 0;

            color: rgba(0, 0, 0, 0.9);

            font-size: .78rem;

            white-space: normal;

        }

        .cart-swal .cart-line form {

            display: inline-flex;

            gap: 6px;

            align-items: center;

            flex-wrap: nowrap;

        }

        .cart-swal .cart-line-total {

            text-align: right;

            font-size: .8rem;

            white-space: nowrap;

        }

        @media (max-width: 680px) {

            .cart-swal .cart-line {

                grid-template-columns: 48px minmax(0, 1fr);

                grid-template-rows: auto auto auto;

            }

            .cart-swal .cart-line-total {

                grid-column: 2;

                grid-row: 1;

            }

            .cart-swal [data-cart-update] {

                grid-column: 2;

                grid-row: 3;

            }

        }

        .cart-swal .cart-line {

            grid-template-columns: 56px minmax(0, 1fr) auto minmax(110px, max-content);

            column-gap: 12px;

            row-gap: 4px;

            align-items: center;

        }

        .cart-swal .cart-line-thumb {

            align-self: center;

        }

        .cart-swal .cart-line-info {

            min-width: 0;

        }

        .cart-swal [data-cart-update] {

            justify-self: start;

            align-self: center;

        }

        .cart-swal .cart-line-total {

            justify-self: end;

        }

        .cart-swal .cart-summary-card {

            border-radius: 6px;

            padding: 22px;

            background: rgb(80 80 80);

            border: 1px solid rgba(255, 195, 120, .15);

            box-shadow: 0 16px 35px rgba(0, 0, 0, .45);

            display: flex;

            flex-direction: column;

            gap: 14px;

        }

        .cart-swal .cart-summary-row {

            display: flex;

            justify-content: space-between;

            font-size: .9rem;

            color: rgba(255, 247, 234, .8);

        }

        .cart-swal .cart-summary-total {

            border-top: 1px dashed rgba(255, 195, 120, .3);

            padding-top: 12px;

            display: flex;

            justify-content: space-between;

            align-items: center;

        }

        /* Compacta o controle de quantidade dentro do modal do carrinho */
        .cart-swal .qty-control input {

            width: 28px;

            padding: 2px 2px 0px 10px;

        }

        .cart-swal .qty-control button {

            width: 24px;

        }

        .cart-swal .cart-summary-total strong {

            font-size: 1.5rem;

            color: #fff4dc;

        }
        

        .cart-swal .cart-actions {

            display: flex !important;

            flex-direction: row;

            flex-wrap: wrap;

            gap: 10px;

            align-items: center;

        }

        .cart-swal .cart-actions > * {

            flex: 0 0 auto;

        }

        .cart-swal .cart-actions form {

            flex: 0 0 auto;

            display: flex;

            gap: 8px;

            align-items: center;

        }

        .cart-swal .cart-actions button,

        .cart-swal .cart-actions a {

            flex: 0 0 auto;

            min-width: auto;

            border-radius: 12px;

            border: none;

            padding: 14px 20px;

            text-transform: uppercase;

            letter-spacing: .16em;

            font-size: .7rem;

            font-weight: 700;

            text-align: center;

            cursor: pointer;

            transition: transform .2s ease, box-shadow .2s ease, color .2s ease;

        }

        .cart-swal .cart-actions button {

            background: linear-gradient(130deg, #0f172a, #1f2a44);

            color: #d6e3ff;

            box-shadow: inset 0 0 0 1px rgba(148, 163, 184, .4);

        }

        .cart-swal .cart-actions button.btn-success {

            background: linear-gradient(130deg, #16a34a, #059669);

            color: #fff;

            box-shadow: 0 15px 25px rgba(5, 150, 105, .35);

        }

        .cart-swal .cart-actions button:hover {

            transform: translateY(-1px);

            color: #f8fbff;

        }

        .cart-swal .cart-actions a {

            background: linear-gradient(120deg, #1d4ed8, #2563eb);

            color: #f8fafc;

            text-decoration: none;

            box-shadow: 0 17px 26px rgba(37, 99, 235, .32);

        }

        .cart-swal .cart-actions a:hover {

            transform: translateY(-1px);

            box-shadow: 0 22px 32px rgba(37, 99, 235, .45);

        }

        .cart-swal .cart-empty-hint {

            font-size: .85rem;

            color: rgba(255, 245, 230, .7);

            margin: 0;

        }

        .swal-btn-no-shadow {

            box-shadow: none !important;

            text-shadow: none !important;

        }

        .store-empty {

            border-radius: 20px;

            border: 1px dashed rgba(255, 195, 120, .35);

            padding: 32px;

            text-align: center;

            color: #ffe7ca;

            background: rgba(0, 0, 0, .35);

        }
    </style>

@endpush



@section('content')

    @php

        // Ícone de lixeira usado nos botões de remover na sacola.
        $cartTrashSvg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" aria-hidden="true"><path fill="#f37e98" d="M25,30l3.645,47.383C28.845,79.988,31.017,82,33.63,82h32.74c2.613,0,4.785-2.012,4.985-4.617L75,30"></path><path fill="#f15b6c" d="M65 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S65 36.35 65 38zM53 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S53 36.35 53 38zM41 38v35c0 1.65-1.35 3-3 3s-3-1.35-3-3V38c0-1.65 1.35-3 3-3S41 36.35 41 38zM77 24h-4l-1.835-3.058C70.442 19.737 69.14 19 67.735 19h-35.47c-1.405 0-2.707.737-3.43 1.942L27 24h-4c-1.657 0-3 1.343-3 3s1.343 3 3 3h54c1.657 0 3-1.343 3-3S78.657 24 77 24z"></path><path fill="#1f212b" d="M66.37 83H33.63c-3.116 0-5.744-2.434-5.982-5.54l-3.645-47.383 1.994-.154 3.645 47.384C29.801 79.378 31.553 81 33.63 81H66.37c2.077 0 3.829-1.622 3.988-3.692l3.645-47.385 1.994.154-3.645 47.384C72.113 80.566 69.485 83 66.37 83zM56 20c-.552 0-1-.447-1-1v-3c0-.552-.449-1-1-1h-8c-.551 0-1 .448-1 1v3c0 .553-.448 1-1 1s-1-.447-1-1v-3c0-1.654 1.346-3 3-3h8c1.654 0 3 1.346 3 3v3C57 19.553 56.552 20 56 20z"></path><path fill="#1f212b" d="M77,31H23c-2.206,0-4-1.794-4-4s1.794-4,4-4h3.434l1.543-2.572C28.875,18.931,30.518,18,32.265,18h35.471c1.747,0,3.389,0.931,4.287,2.428L73.566,23H77c2.206,0,4,1.794,4,4S79.206,31,77,31z M23,25c-1.103,0-2,0.897-2,2s0.897,2,2,2h54c1.103,0,2-0.897,2-2s-0.897-2-2-2h-4c-0.351,0-0.677-0.185-0.857-0.485l-1.835-3.058C69.769,20.559,68.783,20,67.735,20H32.265c-1.048,0-2.033,0.559-2.572,1.457l-1.835,3.058C27.677,24.815,27.351,25,27,25H23z"></path><path fill="#1f212b" d="M61.5 25h-36c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h36c.276 0 .5.224.5.5S61.776 25 61.5 25zM73.5 25h-5c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h5c.276 0 .5.224.5.5S73.776 25 73.5 25zM66.5 25h-2c-.276 0-.5-.224-.5-.5s.224-.5.5-.5h2c.276 0 .5.224.5.5S66.776 25 66.5 25zM50 76c-1.654 0-3-1.346-3-3V38c0-1.654 1.346-3 3-3s3 1.346 3 3v25.5c0 .276-.224.5-.5.5S52 63.776 52 63.5V38c0-1.103-.897-2-2-2s-2 .897-2 2v35c0 1.103.897 2 2 2s2-.897 2-2v-3.5c0-.276.224-.5.5-.5s.5.224.5.5V73C53 74.654 51.654 76 50 76zM62 76c-1.654 0-3-1.346-3-3V47.5c0-.276.224-.5.5-.5s.5.224.5.5V73c0 1.103.897 2 2 2s2-.897 2-2V38c0-1.103-.897-2-2-2s-2 .897-2 2v1.5c0 .276-.224.5-.5.5S59 39.776 59 39.5V38c0-1.654 1.346-3 3-3s3 1.346 3 3v35C65 74.654 63.654 76 62 76z"></path><path fill="#1f212b" d="M59.5 45c-.276 0-.5-.224-.5-.5v-2c0-.276.224-.5.5-.5s.5.224.5.5v2C60 44.776 59.776 45 59.5 45zM38 76c-1.654 0-3-1.346-3-3V38c0-1.654 1.346-3 3-3s3 1.346 3 3v35C41 74.654 39.654 76 38 76zM38 36c-1.103 0-2 .897-2 2v35c0 1.103.897 2 2 2s2-.897 2-2V38C40 36.897 39.103 36 38 36z"></path></svg>';

        $player = session('player');
        $walletTotal = (int) ($walletTotal ?? 0);

        $cartCount = $cartLines->sum('quantity');

    @endphp

    <div class="account-wrap">

        @include('partials.account-sidebar', [
            'sidebarActive' => 'store',
            'playerSidebar' => $player ?? null,
            'storeCategories' => $categories ?? collect(),
            'storeActiveCategory' => $categorySlug ?? '',
            'storeCategoryFilter' => ['search' => $search ?? '', 'order' => $order ?? 'featured'],
        ])

        <div class="account-main">

    <div class="store-hero">

        <div class="store-hero-content">

            <div>

                <span class="store-pulse">Loja oficial</span>

                <h1>Equipe sua jornada</h1>

                <p>Itens entregues diretamente no seu inventário in-game após a confirmação. Monte a sacola,

                    confirme o checkout e receba em segundos.</p>

            </div>

            <div>

                <p
                    style="text-transform:uppercase; letter-spacing:.2em; font-size:.78rem; color:#ffdfb6; margin-bottom:6px;">

                    Sacola</p>

                <div style="font-size:1.4rem; font-weight:700; color:#ffbe67;">

                    {{ $cartCount }} item{{ $cartCount === 1 ? '' : 's' }}

                </div>

                
                <p style="margin-top:2px; color:#ffeede;">Saldo:

                    <strong>{{ number_format($walletTotal, 0, ',', '.') }}</strong> eCoins
                </p>

            </div>

        </div>

    </div>

    @if($tableMissing)

        <div class="store-empty">

            <h3>Migração pendente</h3>
            <p>As tabelas da loja não foram encontradas. Execute as migrations <code>shop_categories</code>,
            <p>As tabelas da loja não foram encontradas. Execute as migrations <code>shop_categories</code>,
                <code>global_items</code>, <code>store_orders</code> e <code>store_order_items</code> para liberar o catálogo.
            </p>

        </div>

        @php

            $items = collect();

        @endphp

    @endif

    @unless($tableMissing)

        <div class="store-layout">
            <div class="store-main">
                <div class="store-toolbar">
                    <div class="store-toolbar-info">
                        {{ $cartCount }} item{{ $cartCount === 1 ? '' : 's' }} no Carrinho total de
                        <strong>{{ number_format($cartTotal, 0, ',', '.') }} eCoins</strong>
                        (máximo 30 itens por pedido)
                    </div>
                    <button type="button" class="store-cart-button {{ $cartLines->isEmpty() ? 'disabled' : '' }}" data-cart-trigger>
                        <span class="store-cart-button__icon"><i class="fa-solid fa-bag-shopping"></i></span>
                        <span class="store-cart-button__label">Ver Carrinho</span>
                    </button>
                </div>
                <section class="store-items-panel">
                    <div class="store-items">
                        @if($items->isNotEmpty())
                            @foreach($items as $item)
                                @php
                                    $image = $item->image_path;
                                if ($image && !str_starts_with($image, 'http://') && !str_starts_with($image, 'https://')) {
                                    $image = asset(ltrim($image, '/'));
                                }
                                $image = $image ?: asset('images/shop-icon.png');
                                $categoryName = $item->display_category_name ?? 'Colecionável';
                                $price = $item->price;
                                    $isFeatured = $item->is_featured;
                                    $isHot = $item->is_hot;
                                    $isNew = $item->is_new;
                                    $forceSlots = collect($item->force_slots)
                                        ->filter(fn ($value) => is_string($value) && trim($value) !== '')
                                        ->values()
                                        ->take(3);
                                    $detailPayload = [
                                        'name' => $item->name,
                                        'summary' => $item->summary,
                                        'description' => $item->description ?: data_get($item->meta, 'description', ''),
                                        'details' => data_get($item->meta, 'details', ''),
                                        'category' => $categoryName,
                                        'price' => number_format($price, 0, ',', '.') . ' eCoins',
                                        'image' => $image,
                                        'force_slots' => $forceSlots->toArray(),
                                    ];
                                @endphp
                            <article class="store-card">
                                @if($isFeatured || $isHot || $isNew)
                                    <div class="store-badges" style="margin-bottom: 8px;">
                                        @if($isFeatured)
                                            <span class="store-badge">Destaque</span>
                                        @endif
                                        @if($isHot)
                                            <span class="store-badge danger">Popular</span>
                                        @endif
                                        @if($isNew)
                                            <span class="store-badge">Novo</span>
                                        @endif
                                    </div>
                                @endif
                                <div class="store-card-media">
                                    <img src="{{ $image }}" alt="{{ $item->name }}">
                                </div>
                                <div class="store-card-body">
                                    <h3>{{ $item->name }}</h3>
                                    @if($forceSlots->isNotEmpty())
                                        <div class="store-force-icons" aria-label="Atributos do item">
                                            @foreach($forceSlots as $slot)
                                                <span class="store-force-icon" style="background-position: {{ $slot }};" title="{{ $slot }}"></span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <form method="POST" action="{{ route('store.cart.store', $item) }}" class="store-card-actions">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <div class="store-card-detail-link">
                                        <a href="#"
                                           class="store-card-detail-link__trigger"
                                           data-store-detail='@json($detailPayload, JSON_UNESCAPED_SLASHES)'
                                           role="button">
                                            Ver detalhes
                                        </a>
                                    </div>
                                    <div class="store-card-price-wrapóstyle="width:100%; justify-content:flex-start;">
                                        <div class="store-card-price-info">
                                            <span>Preço</span>
                                            <span>{{ number_format($price, 0, ',', '.') }} eCoins</span>
                                        </div>
                                    </div>

                                    <div class="store-card-meta">

                                        <span>

                                            @if(is_null($item->bound_idx))

                                                Item livre para comércio

                                            @elseif($item->bound_idx === 4096)

                                                Item ligado à conta

                                            @elseif($item->bound_idx === 1572864)

                                                Item ligado ao personagem

                                            @else

                                                Item livre para comércio

                                            @endif

                                        </span>

                                    </div>

                                    <button type="submit" class="store-card-btn">Adicionar ao Carrinho</button>

                            </form>

                        </article>

                        @endforeach

                        @else

                            <div class="store-empty" style="grid-column: 1 / -1;">

                                Nenhum item encontrado com os filtros atuais.

                            </div>

                        @endif

                    </div>

                </section>

            </div>

        </div>

    @endunless

@endsection

<div id="cart-modal-template" style="display:none;">

    <div class="cart-swal">

        <button type="button" class="cart-swal-close" data-cart-close>
            <img src="{{ asset('images/close-button.png') }}" alt="Fechar Carrinho">
        </button>

        <div class="cart-swal-left">

            <div class="cart-swal-heading">

                <div class="cart-swal-icon" aria-hidden="true">
                    <img src="{{ asset('images/game-icon.png') }}" alt="Ícone do jogo">
                </div>

                <div>

                    <h3 style="color:black;">Carrinho</h3>

                    <p style="color:black;">Confira o que está prestes a comprar antes de finalizar.</p>

                </div>

            </div>
            <div class="cart-lines" data-cart-lines style="{{ $cartLines->isEmpty() ? 'display:none;' : '' }}">

                @foreach($cartLines as $line)

                    @php

                        $item = $line['item'];

                        $thumb = $item->image_path;

                        if ($thumb && !str_starts_with($thumb, 'http://') && !str_starts_with($thumb, 'https://')) {

                            $thumb = asset(ltrim($thumb, '/'));

                        }

                        $thumb = $thumb ?: asset('images/shop-icon.png');

                        $unitPrice = data_get($line, 'price', $item->price ?? 0);

                        $isRemovable = $line['quantity'] <= 1;

                    @endphp

                    <div class="cart-line"
                         data-cart-line
                         data-unit-price="{{ $unitPrice }}"
                         data-quantity="{{ $line['quantity'] }}">

                        <div class="cart-line-thumb">

                            <img src="{{ $thumb }}" alt="{{ $item->name }}">

                        </div>

                        <div class="cart-line-info">
                            <h4>{{ $item->name }}</h4>
                            <p data-cart-line-price>
                                <span data-cart-line-qty>{{ str_pad($line['quantity'], 2, '0', STR_PAD_LEFT) }}</span>
                                x
                                <span data-cart-unit-price>{{ number_format($unitPrice, 0, ',', '.') }}</span>
                                eCoins
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('store.cart.update', $item) }}"
                              data-cart-update>

                            @csrf

                            @method('PUT')

                            <div class="qty-control">

                                <button type="button"
                                        data-qty-btn="-1"
                                        data-trash="false"
                                        aria-label="Diminuir quantidade">
                                    <span class="qty-btn-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
                                            <circle cx="12" cy="12" r="11" fill="currentColor" />
                                            <rect x="5" y="10.5" width="14" height="3" rx="1.5" fill="#fff" />
                                        </svg>
                                    </span>
                                </button>

                                <input type="number"
                                       name="quantity"
                                       value="{{ str_pad($line['quantity'], 2, '0', STR_PAD_LEFT) }}"
                                       min="1"
                                       max="30"
                                       data-cart-qty-input>

                                <button type="button"
                                        data-qty-btn="1"
                                        aria-label="Adicionar unidade">
                                    <span class="qty-btn-icon" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true">
                                            <circle cx="12" cy="12" r="11" fill="currentColor" />
                                            <rect x="5" y="10.5" width="14" height="3" rx="1.5" fill="#fff" />
                                            <rect x="10.5" y="5" width="3" height="14" rx="1.5" fill="#fff" />
                                        </svg>
                                    </span>
                                </button>

                            </div>

                        </form>

                        <form method="POST"
                              action="{{ route('store.cart.destroy', $item) }}"
                              data-cart-remove
                              style="display:none;">

                            @csrf

                            @method('DELETE')

                        </form>

                        <div class="cart-line-total">
                            <strong>
                                <span data-cart-line-subtotal>{{ number_format($line['subtotal'], 0, ',', '.') }}</span>
                                eCoins
                            </strong>
                        </div>

                    </div>

                @endforeach

            </div>

            <div class="store-empty" data-cart-empty style="{{ $cartLines->isEmpty() ? '' : 'display:none;' }}">

                Seu Carrinho está vazio. Adicione itens para visualizar aqui.

            </div>

            <div class="cart-summary-card" data-cart-summary style="{{ $cartLines->isEmpty() ? 'display:none;' : '' }}">

                <!--<div class="cart-summary-row">

                    <span>Itens únicos</span>

                    <strong data-cart-summary-items>{{ $cartLines->count() }}</strong>

                </div>-->

                <div class="cart-summary-row">

                    <span>Quantidade de Itens</span>

                    <strong data-cart-summary-units>{{ number_format($cartLines->sum('quantity'), 0, ',', '.') }}</strong>

                </div>

                <div class="cart-summary-row">

                    <span>Saldo disponível</span>

                    <strong>{{ number_format($walletTotal, 0, ',', '.') }}</strong>

                </div>

                <div class="cart-summary-total">

                    <strong>Total</strong>

                    <strong>
                        <span data-cart-summary-total>{{ number_format($cartTotal, 0, ',', '.') }}</span>
                        eCoins
                    </strong>

                </div>
                <div class="cart-limit-warning" data-cart-limit-warning style="display:none;color:#f87171;font-size:.85rem;margin-top:1px;">
                    Limite de 30 itens atingido..
                </div>

            </div>

                <div class="cart-actions" data-cart-actions>

                    <form method="POST" action="{{ route('store.cart.clear') }}">

                        @csrf

                        @method('DELETE')

                        <button type="submit">Esvaziar</button>

                    </form>

                    <form method="POST" action="{{ route('store.checkout.store') }}" data-cart-checkout style="display:flex;align-items:center;gap:8px;">
                        @csrf
                        <input type="hidden" name="accept_terms" value="1">
                        <button type="submit"
                                class="btn btn-success"
                                data-cart-checkout-trigger
                                style="display:inline-flex;align-items:center;justify-content:center;padding:12px 18px; margin-top: 348px; margin-left: 200px;">
                            Finalizar
                        </button>
                    </form>

                    @if(!$player)
                        <a href="#modal-login" class="open_modal">Entrar para comprar</a>
                    @endif

                </div>

            <p class="cart-empty-hint" data-cart-empty-hint style="{{ $cartLines->isEmpty() ? '' : 'display:none;' }}">
                Adicione itens para finalizar sua compra.
            </p>

        </div>

        <div class="cart-swal-right"></div>

    </div>

</div>

    </div>

</div>

        <div class="store-detail-modal" id="store-detail-modal" aria-hidden="true">
        <div class="store-detail-modal__backdrop" data-store-detail-dismiss></div>
        <div class="store-detail-modal__panel" role="dialog" aria-modal="true">
            <a href="#" class="store-detail-modal__close store-detail-modal__close-link" data-store-detail-dismiss aria-label="Fechar">&times;</a>
            <div class="store-detail-modal__body">
                <img class="store-detail-modal__image" src="" alt="" data-store-detail-image>
                <div class="store-detail-modal__content">
                <div class="store-detail-modal__row">
                    <div>
                        <div class="store-detail-modal__label" data-store-detail-category></div>
                        <h3 data-store-detail-name></h3>
                    </div>
                    <div class="store-detail-modal__label" data-store-detail-price></div>
                </div>
                <p class="store-detail-modal__description" data-store-detail-description></p>
                <div class="store-detail-modal__icons" data-store-detail-icons></div>
                <div class="store-detail-modal__description" data-store-detail-details></div>
            </div>
        </div>
    </div>
</div>

    @push('scripts')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const CART_TRASH_SVG = @json($cartTrashSvg);
        const CART_MINUS_ICON = @json('<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><circle cx="12" cy="12" r="11" fill="currentColor" /><rect x="5" y="10.5" width="14" height="3" rx="1.5" fill="#fff" /></svg>');
        const CART_MODAL_TEMPLATE_ID = 'cart-modal-template';
        const CART_MODAL_SELECTOR = '.cart-swal';
        const CART_NUMBER_FORMAT = new Intl.NumberFormat('pt-BR', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        let currentCartContainer = null;

        function formatCoins(value) {

            return CART_NUMBER_FORMAT.format(value || 0);

        }

        function padQtyInput(input) {

            if (!input) { return; }

            const min = parseInt(input.getAttribute('min') || '1', 10);

            const max = parseInt(input.getAttribute('max') || '9999', 10);

            let value = parseInt(input.value || '0', 10);

            if (isNaN(value)) { value = min; }

            value = Math.min(max, Math.max(min, value));

            input.value = String(value).padStart(2, '0');

        }

        function submitCartForm(form) {

            if (!form) { return Promise.resolve(); }

            const action = form.getAttribute('action');

            if (!action) { return Promise.resolve(); }

            const formData = new FormData(form);

            return fetch(action, {

                method: 'POST',

                body: formData,

                credentials: 'same-origin',

                headers: {

                    'X-Requested-With': 'XMLHttpRequest'

                }

            }).catch(function () {});

        }

        function persistCartTemplateFrom(container) {

            if (!container) { return; }

            const template = document.getElementById(CART_MODAL_TEMPLATE_ID);

            if (template) {

                template.innerHTML = container.outerHTML;

            }

        }

        function updateCartLineDisplay(line, qty) {

            if (!line) { return; }

            line.dataset.quantity = qty;

            const qtyEl = line.querySelector('[data-cart-line-qty]');

            if (qtyEl) { qtyEl.textContent = String(qty).padStart(2, '0'); }
            const qtyInput = line.querySelector('[data-cart-qty-input]');
            if (qtyInput) { qtyInput.value = String(qty); }

            const unitPrice = parseInt(line.dataset.unitPrice || '0', 10);

            const unitEl = line.querySelector('[data-cart-unit-price]');

            if (unitEl) { unitEl.textContent = formatCoins(unitPrice); }

            const subtotalEl = line.querySelector('[data-cart-line-subtotal]');

            if (subtotalEl) { subtotalEl.textContent = formatCoins(qty * unitPrice); }

        }

        function updateLimitWarning(container, total) {
            if (!container) { return; }
            const warning = container.querySelector('[data-cart-limit-warning]');
            if (!warning) { return; }
            warning.style.display = total >= 30 ? '' : 'none';
        }

        function updateCartSummary(container) {

            container = container || currentCartContainer;

            if (!container) { return; }

            const lines = Array.from(container.querySelectorAll('[data-cart-line]'));

            const itemsEl = container.querySelector('[data-cart-summary-items]');

            const unitsEl = container.querySelector('[data-cart-summary-units]');

            const totalEl = container.querySelector('[data-cart-summary-total]');

            let units = 0;

            let total = 0;

            lines.forEach(function (line) {

                const qty = parseInt(line.dataset.quantity || '0', 10);

                const unitPrice = parseInt(line.dataset.unitPrice || '0', 10);

                units += qty;

                total += qty * unitPrice;

            });

            if (itemsEl) { itemsEl.textContent = lines.length; }

            if (unitsEl) { unitsEl.textContent = formatCoins(units); }

            if (totalEl) { totalEl.textContent = formatCoins(total); }

            updateLimitWarning(container, units);

        }

        function toggleCartEmptyState(container) {

            container = container || currentCartContainer;

            if (!container) { return; }

            const hasItems = container.querySelector('[data-cart-line]') !== null;

            const lines = container.querySelector('[data-cart-lines]');

            const empty = container.querySelector('[data-cart-empty]');

            const summary = container.querySelector('[data-cart-summary]');

            const actions = container.querySelector('[data-cart-actions]');

            const emptyHint = container.querySelector('[data-cart-empty-hint]');

            if (lines) { lines.style.display = hasItems ? '' : 'none'; }

            if (empty) { empty.style.display = hasItems ? 'none' : ''; }

            if (summary) { summary.style.display = hasItems ? '' : 'none'; }

            if (actions) { actions.style.display = hasItems ? '' : 'none'; }

            if (emptyHint) { emptyHint.style.display = hasItems ? 'none' : ''; }

        }

        function refreshCartTrashStates(root) {

            const scope = root || currentCartContainer;

            if (!scope) { return; }

            scope.querySelectorAll('[data-cart-update]').forEach(function (form) {

                const input = form.querySelector('[data-cart-qty-input]');

                const minusBtn = form.querySelector('[data-qty-btn="-1"]');

                if (!input || !minusBtn) { return; }

                const qty = parseInt(input.value || '0', 10);

                const isTrash = qty <= 1;

                minusBtn.setAttribute('data-trash', isTrash ? 'true' : 'false');

                const icon = minusBtn.querySelector('.qty-btn-icon');

                if (icon) {

                    icon.innerHTML = isTrash ? CART_TRASH_SVG : CART_MINUS_ICON;

                }

                minusBtn.setAttribute('aria-label', isTrash ? 'Remover item da sacola' : 'Diminuir quantidade');

            });

        }

        function handleCartLineChange(line, qty) {

            if (!line) { return; }

            const container = line.closest(CART_MODAL_SELECTOR);

            updateCartLineDisplay(line, qty);

            updateCartSummary(container);

            toggleCartEmptyState(container);

            refreshCartTrashStates(container);

            persistCartTemplateFrom(container);

        }

        function handleLineRemoval(line) {

            if (!line) { return; }

            const container = line.closest(CART_MODAL_SELECTOR);

            line.remove();

            updateCartSummary(container);

            toggleCartEmptyState(container);

            persistCartTemplateFrom(container);

        }

        function adjustGenericQuantity(button, direction) {

            const wrap = button.closest('.qty-control') || button.parentElement;

            const input = wrap ? wrap.querySelector('input[type="number"]') : null;

            if (!input) { return; }

            const min = parseInt(input.getAttribute('min') || '0', 10);

            const max = parseInt(input.getAttribute('max') || '9999', 10);

            const current = parseInt(input.value || '0', 10);

            let next = current + direction;

            if (isNaN(next)) { next = min; }

            next = Math.min(max, Math.max(min, next));

            input.value = next;
            padQtyInput(input);

        }

        function openCartSwal() {

            const template = document.getElementById(CART_MODAL_TEMPLATE_ID);

            if (!template || typeof Swal === 'undefined') { return; }

            Swal.fire({

                html: template.innerHTML,

                showConfirmButton: false,

                width: 'min(1100px, 100%)',

                maxWidth: 'none',

                padding: 0,

                customClass: {

                    popup: 'cart-swal-popup'

                },

                didOpen: function (popup) {

                    currentCartContainer = popup.querySelector(CART_MODAL_SELECTOR);

                    updateCartSummary(currentCartContainer);

                    toggleCartEmptyState(currentCartContainer);

                    refreshCartTrashStates(currentCartContainer);

                },

                didClose: function () {

                    currentCartContainer = null;

                }

            });

        }

        document.addEventListener('click', function (event) {

            const closeBtn = event.target.closest('[data-cart-close]');

            if (closeBtn) {

                event.preventDefault();

                if (typeof Swal !== 'undefined') {

                    Swal.close();

                }

                return;

            }

            const cartTrigger = event.target.closest('[data-cart-trigger]');

            if (cartTrigger) {

                event.preventDefault();

                if (!cartTrigger.classList.contains('disabled')) {

                    openCartSwal();

                }

                return;

            }

            const button = event.target.closest('[data-qty-btn]');

            if (!button) { return; }

            const container = button.closest(CART_MODAL_SELECTOR) || currentCartContainer;
            const totalUnitsEl = (container && container.querySelector('[data-cart-summary-units]')) || document.querySelector('[data-cart-summary-units]');
            const totalUnits = totalUnitsEl ? parseInt(totalUnitsEl.textContent.replace(/\D/g, ''), 10) : 0;
            const direction = parseInt(button.getAttribute('data-qty-btn'), 10);

            if (direction > 0 && totalUnits >= 30) {
                event.preventDefault();
                updateLimitWarning(container, 30);
                return;
            }

            if (isNaN(direction)) { return; }

            const cartForm = button.closest('[data-cart-update]');

            if (!cartForm) {

                adjustGenericQuantity(button, direction);

                return;

            }

            event.preventDefault();

            const input = cartForm.querySelector('[data-cart-qty-input]');

            if (!input) { return; }

            const line = cartForm.closest('[data-cart-line]');

            const destroyForm = line ? line.querySelector('[data-cart-remove]') : null;

            const current = parseInt(input.value || '0', 10);

            if (direction < 0 && current <= 1) {

                if (!destroyForm) { return; }

                if (line) { line.classList.add('cart-line-removing'); }

                submitCartForm(destroyForm).then(function () {

                    handleLineRemoval(line);

                });

                return;

            }

            const min = parseInt(input.getAttribute('min') || '1', 10);

            const max = parseInt(input.getAttribute('max') || '9999', 10);

            let next = current + direction;

            if (isNaN(next)) { next = min; }

            next = Math.min(max, Math.max(min, next));

            input.value = next;
            padQtyInput(input);

            handleCartLineChange(line, next);

            submitCartForm(cartForm);

        });

        document.addEventListener('input', function (event) {

            const input = event.target.closest('[data-cart-qty-input]');

            if (!input) { return; }

            const form = input.closest('[data-cart-update]');

            if (!form) { return; }

            refreshCartTrashStates(form);

        });

        document.addEventListener('change', function (event) {

            const input = event.target.closest('[data-cart-qty-input]');

            if (!input) { return; }

            const form = input.closest('[data-cart-update]');

            if (!form) { return; }

            const qty = parseInt(input.value || '0', 10);

            const line = form.closest('[data-cart-line]');

            const destroyForm = line ? line.querySelector('[data-cart-remove]') : null;

            if (qty <= 0) {

                submitCartForm(destroyForm).then(function () {

                    handleLineRemoval(line);

                });

                return;

            }

            padQtyInput(input);

            handleCartLineChange(line, qty);

            submitCartForm(form);

        });

        document.addEventListener('submit', function (event) {
            const form = event.target.closest('[data-cart-checkout]');
            if (!form) { return; }
            event.preventDefault();
            const submitNow = function () {
                const clone = form.cloneNode(true);
                clone.style.display = 'none';
                document.body.appendChild(clone);
                clone.submit();
            };
            if (typeof Swal === 'undefined') {
                submitNow();
                return;
            }
            Swal.fire({
                title: 'Confirmar compra',
                html: '<p style="margin:0 0 6px">Deseja finalizar e entregar os itens agora?</p><small>O saldo será debitado imediatamente.</small>',
                iconHtml: '<i class="fa-solid fa-sack-dollar"></i>',
                iconColor: '#16a34a',
                showCancelButton: true,
                confirmButtonText: 'Concluir',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#dc2626',
                customClass: {
                    confirmButton: 'swal-btn-no-shadow',
                    cancelButton: 'swal-btn-no-shadow'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    submitNow();
                }
            });
        });

    </script>

    <script>
        (function () {
            const modal = document.getElementById('store-detail-modal');
            if (!modal) { return; }

            const nameEl = modal.querySelector('[data-store-detail-name]');
            const categoryEl = modal.querySelector('[data-store-detail-category]');
            const priceEl = modal.querySelector('[data-store-detail-price]');
            const descriptionEl = modal.querySelector('[data-store-detail-description]');
            const detailsEl = modal.querySelector('[data-store-detail-details]');
            const imageEl = modal.querySelector('[data-store-detail-image]');
            const iconsWrapper = modal.querySelector('[data-store-detail-icons]');
            const parseSlotPosition = function (slot) {
                if (!slot) {
                    return null;
                }

                if (typeof slot === 'object' && slot.position) {
                    return slot.position;
                }

                if (typeof slot === 'string') {
                    return slot.trim() || null;
                }

                if (typeof slot === 'number' && Number.isFinite(slot)) {
                    return defaultForceIconPosition(slot);
                }

                return null;
            };

            const defaultForceIconPosition = function (index) {
                const columns = 12;
                const step = 60;
                const offsetX = 10;
                const offsetY = 11;
                const safeIndex = Math.max(0, index);
                const column = safeIndex % columns;
                const row = Math.floor(safeIndex / columns);
                const x = -(offsetX + column * step);
                const y = -(offsetY + row * step);
                return `${x}px ${y}px`;
            };
            const decodeEntities = function (value) {
                if (!value) { return ''; }

                return value
                    .replace(/&lt;/g, '<')
                    .replace(/&gt;/g, '>')
                    .replace(/&amp;/g, '&')
                    .replace(/&quot;/g, '"')
                    .replace(/&#39;/g, "'");
            };

            const openModal = function (payload) {
            if (!payload) { return; }
            nameEl.textContent = payload.name || 'Detalhes do item';
            categoryEl.textContent = payload.category || 'Categoria';
            priceEl.textContent = payload.price || '';
            descriptionEl.innerHTML = decodeEntities(payload.description || payload.summary || '');

            detailsEl.innerHTML = decodeEntities(payload.details || '');
            imageEl.src = payload.image || "{{ asset('images/shop-icon.png') }}";
            imageEl.alt = payload.name || 'Item';

            iconsWrapper.innerHTML = '';
            const rawSlots = payload.force_slots || [];
            rawSlots.forEach(function (slot) {
                const position = parseSlotPosition(slot);
                if (!position) {
                    return;
                }
                const span = document.createElement('span');
                span.className = 'store-force-icon';
                span.style.backgroundPosition = position;
                iconsWrapper.appendChild(span);
            });

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            };

            const closeModal = function () {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
            };

                modal.querySelectorAll('[data-store-detail-dismiss]').forEach(function (el) {
                el.addEventListener('click', function (event) {
                    event.preventDefault();
                    closeModal();
                });
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            document.querySelectorAll('[data-store-detail]').forEach(function (trigger) {
                trigger.addEventListener('click', function (event) {
                    event.preventDefault();
                    try {
                        const payload = JSON.parse(trigger.getAttribute('data-store-detail') || '{}');
                        openModal(payload);
                    } catch (error) {
                        console.error('Falha ao ler detalhe do item', error);
                    }
                });
            });
        }());
    </script>

@endpush































