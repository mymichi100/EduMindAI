import Alpine from 'alpinejs';
import {
    ArrowLeft,
    ArrowRight,
    AtSign,
    Award,
    Bell,
    BookOpen,
    BookOpenCheck,
    BrainCircuit,
    Calculator,
    CalendarDays,
    Camera,
    ChartColumn,
    Check,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CircleAlert,
    CircleCheck,
    Clock,
    Eye,
    EyeOff,
    Filter,
    FlaskConical,
    GraduationCap,
    History,
    Info,
    KeyRound,
    Languages,
    LayoutDashboard,
    ListChecks,
    Lock,
    LogOut,
    Mail,
    Menu,
    Moon,
    MessageCircle,
    Monitor,
    NotebookPen,
    Palette,
    Pencil,
    Play,
    Plus,
    Save,
    Search,
    Send,
    Settings,
    ShieldCheck,
    Sparkles,
    Square,
    Sun,
    Target,
    Timer,
    Trash2,
    TrendingDown,
    TrendingUp,
    UserRound,
    X,
    createIcons,
} from 'lucide';

window.Alpine = Alpine;

const themeKey = 'edumind-theme';
const prefersLight = window.matchMedia('(prefers-color-scheme: light)');

const getThemePreference = () => {
    try {
        const stored = localStorage.getItem(themeKey);

        return ['light', 'dark', 'system'].includes(stored) ? stored : 'dark';
    } catch (error) {
        return 'dark';
    }
};

const applyTheme = (preference, persist = true) => {
    const resolved = preference === 'system'
        ? (prefersLight.matches ? 'light' : 'dark')
        : preference;
    const root = document.documentElement;

    root.classList.toggle('light', resolved === 'light');
    root.classList.toggle('dark', resolved === 'dark');
    root.style.colorScheme = resolved;
    document.querySelector('meta[name="theme-color"]')
        ?.setAttribute('content', resolved === 'light' ? '#F4F5FA' : '#0B1120');

    if (persist) {
        try {
            localStorage.setItem(themeKey, preference);
        } catch (error) {
            // The applied theme still works for this page view.
        }
    }
};

window.EduMindTheme = {
    get: getThemePreference,
    resolved: () => (getThemePreference() === 'system'
        ? (prefersLight.matches ? 'light' : 'dark')
        : getThemePreference()),
    set: (preference) => {
        if (['light', 'dark', 'system'].includes(preference)) {
            applyTheme(preference);
        }
    },
};

prefersLight.addEventListener('change', () => {
    if (getThemePreference() === 'system') {
        applyTheme('system', false);
    }
});

applyTheme(getThemePreference(), false);

Alpine.start();

const renderIcons = () =>
    createIcons({
        icons: {
            ArrowLeft,
            ArrowRight,
            AtSign,
            Award,
            Bell,
            BookOpen,
            BookOpenCheck,
            BrainCircuit,
            Calculator,
            CalendarDays,
            Camera,
            ChartColumn,
            Check,
            ChevronDown,
            ChevronLeft,
            ChevronRight,
            CircleAlert,
            CircleCheck,
            Clock,
            Eye,
            EyeOff,
            Filter,
            FlaskConical,
            GraduationCap,
            History,
            Info,
            KeyRound,
            Languages,
            LayoutDashboard,
            ListChecks,
            Lock,
            LogOut,
            Mail,
            Menu,
            Moon,
            MessageCircle,
            Monitor,
            NotebookPen,
            Palette,
            Pencil,
            Play,
            Plus,
            Save,
            Search,
            Send,
            Settings,
            ShieldCheck,
            Sparkles,
            Square,
            Sun,
            Target,
            Timer,
            Trash2,
            TrendingDown,
            TrendingUp,
            UserRound,
            X,
        },
        attrs: {
            'stroke-width': '1.75',
            'aria-hidden': 'true',
        },
    });

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderIcons);
} else {
    renderIcons();
}
