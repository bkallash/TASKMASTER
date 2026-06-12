<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    background: '#0a0a0a',
                    surface: '#131313',
                    'surface-container-low': '#1c1b1b',
                    'surface-container-high': '#2a2a2a',
                    'surface-container-highest': '#353534',
                    'surface-bright': '#3a3939',
                    'surface-dim': '#131313',
                    'surface-container': '#201f1f',
                    'surface-container-lowest': '#0e0e0e',
                    'surface-variant': '#353534',
                    'surface-tint': '#c6c6c7',
                    'border-subtle': '#262626',
                    primary: '#ffffff',
                    'on-background': '#e5e2e1',
                    'on-surface': '#e5e2e1',
                    'text-primary': '#FFFFFF',
                    'text-secondary': '#808080',
                    'text-on-background': '#e5e2e1',
                    'status-green': '#32D74B',
                    'status-red': '#FF453A',
                    'status-orange': '#FF9F0A',
                    'status-blue': '#0A84FF',
                    'status-purple': '#BF5AF2',
                    outline: '#8e9192',
                    'outline-variant': '#444748',
                },
                spacing: {
                    gutter: '16px',
                    unit: '4px',
                    'sidebar-width': '240px',
                    'container-padding': '24px',
                    'card-gap': '1px',
                    px: '1px',
                },
                borderRadius: {
                    DEFAULT: '0px',
                    lg: '0px',
                    xl: '0px',
                    full: '9999px',
                },
                fontFamily: {
                    'display-lg': ['JetBrains Mono'],
                    'headline-md': ['JetBrains Mono'],
                    'headline-sm': ['JetBrains Mono'],
                    'body-sm': ['JetBrains Mono'],
                    'body-lg': ['JetBrains Mono'],
                    'body-sm': ['JetBrains Mono'],
                    'label-mono': ['JetBrains Mono'],
                    'label-caps': ['JetBrains Mono'],
                    'metric-huge': ['JetBrains Mono'],
                },
                fontSize: {
                    'display-lg': ['40px', {
                        lineHeight: '48px',
                        letterSpacing: '-0.02em',
                        fontWeight: '700'
                    }],
                    'headline-md': ['24px', {
                        lineHeight: '32px',
                        fontWeight: '600'
                    }],
                    'headline-sm': ['20px', {
                        lineHeight: '28px',
                        fontWeight: '600'
                    }],
                    'body-sm': ['14px', {
                        lineHeight: '20px',
                        fontWeight: '400'
                    }],
                    'text-body-sm': ['14px', {
                        lineHeight: '20px',
                        fontWeight: '400'
                    }],
                    'body-lg': ['16px', {
                        lineHeight: '24px',
                        fontWeight: '400'
                    }],
                    'label-mono': ['12px', {
                        lineHeight: '16px',
                        fontWeight: '500'
                    }],
                    'label-caps': ['12px', {
                        lineHeight: '16px',
                        letterSpacing: '0.1em',
                        fontWeight: '700'
                    }],
                    'metric-huge': ['48px', {
                        lineHeight: '48px',
                        fontWeight: '300'
                    }],
                },
            },
        },
    };
</script>
