<style>
    body {
        background-color: #0a0a0a;
    }

    ::-webkit-scrollbar,
    .custom-scrollbar::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track,
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #0a0a0a;
        border-left: 1px solid #262626;
    }

    ::-webkit-scrollbar-thumb,
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #262626;
    }

    ::-webkit-scrollbar-thumb:hover,
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #444748;
    }

    @keyframes blink {
        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }
    }

    .caret-blink::after {
        content: '_';
        animation: blink 1s step-end infinite;
    }

    input:focus,
    textarea:focus,
    select:focus {
        outline: none !important;
        border-color: #ffffff !important;
    }

    input[type="text"],
    input[type="date"],
    input[type="time"],
    textarea,
    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }

    select option {
        background-color: #131313;
        color: #ffffff;
    }

    .grid-bg {
        background-image: linear-gradient(to right, #262626 1px, transparent 1px),
            linear-gradient(to bottom, #262626 1px, transparent 1px);
        background-size: 40px 40px;
        background-color: #0a0a0a;
    }

    .task-row:hover {
        border-color: #ffffff;
    }

    .task-row:hover .task-status-box {
        border-color: #32D74B;
    }

    .task-row.status-done .task-title {
        text-decoration: line-through;
        color: #808080;
    }
</style>
