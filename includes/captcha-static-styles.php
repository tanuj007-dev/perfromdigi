<?php
declare(strict_types=1);

?>
<style>
.pdm-captcha-box {
    display: flex;
    align-items: center;
    gap: 12px;
    max-width: 304px;
    min-height: 74px;
    padding: 10px 14px;
    border: 1px solid #d3d3d3;
    border-radius: 3px;
    background: #f9f9f9;
    box-shadow: 0 0 4px rgba(0, 0, 0, 0.08);
    margin-bottom: 1rem;
}
.pdm-captcha-box input[type="checkbox"] {
    width: 26px;
    height: 26px;
    margin: 0;
    cursor: pointer;
    flex-shrink: 0;
    accent-color: #4285f4;
}
.pdm-captcha-box label.pdm-captcha-label {
    margin: 0;
    font-size: 14px;
    font-weight: 400;
    color: #222;
    cursor: pointer;
    user-select: none;
    line-height: 1.3;
    flex: 1;
}
.pdm-captcha-brand {
    margin-left: auto;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
}
.pdm-captcha-brand img {
    display: block;
    width: 68px;
    height: auto;
}
</style>
