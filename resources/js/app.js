import Alpine from 'alpinejs';
import {
    Activity,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    AtSign,
    Atom,
    Award,
    Ban,
    Bell,
    Bookmark,
    BookMarked,
    BookOpen,
    BookOpenCheck,
    BookOpenText,
    BrainCircuit,
    Briefcase,
    Calculator,
    CalendarDays,
    Camera,
    ChartColumn,
    ChartLine,
    Check,
    CheckCheck,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CircleAlert,
    CircleCheck,
    Clock,
    ClipboardList,
    Copy,
    Cpu,
    Database,
    Dna,
    Download,
    Eye,
    EyeOff,
    FileQuestion,
    FileText,
    Filter,
    Flag,
    FlaskConical,
    FolderOpen,
    Globe2,
    GraduationCap,
    History,
    Info,
    KeyRound,
    Landmark,
    Languages,
    Layers,
    LayoutDashboard,
    Lightbulb,
    ListChecks,
    Lock,
    LockKeyhole,
    LogIn,
    LogOut,
    Mail,
    Menu,
    MessageCircle,
    Minus,
    Monitor,
    MonitorSmartphone,
    Moon,
    NotebookPen,
    Palette,
    PanelLeftClose,
    PanelLeftOpen,
    Paperclip,
    Pencil,
    Percent,
    Play,
    Plus,
    Radar,
    RotateCcw,
    Save,
    Scale,
    Search,
    Send,
    Settings,
    Shapes,
    ShieldAlert,
    ShieldCheck,
    ShieldX,
    Sparkles,
    Square,
    Star,
    Sun,
    Target,
    Timer,
    Trash2,
    TrendingDown,
    TrendingUp,
    TriangleAlert,
    Upload,
    Trophy,
    UserCheck,
    UserCog,
    UserPlus,
    UserRound,
    Users,
    UserX,
    WandSparkles,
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
            Activity,
            ArrowLeft,
            ArrowRight,
            ArrowUpRight,
            AtSign,
            Atom,
            Award,
            Ban,
            Bell,
            Bookmark,
            BookMarked,
            BookOpen,
            BookOpenCheck,
            BookOpenText,
            BrainCircuit,
            Briefcase,
            Calculator,
            CalendarDays,
            Camera,
            ChartColumn,
            ChartLine,
            Check,
            CheckCheck,
            ChevronDown,
            ChevronLeft,
            ChevronRight,
            CircleAlert,
            CircleCheck,
            Clock,
            ClipboardList,
            Copy,
            Cpu,
            Database,
            Dna,
            Download,
            Eye,
            EyeOff,
            FileQuestion,
            FileText,
            Filter,
            Flag,
            FlaskConical,
            FolderOpen,
            Globe2,
            GraduationCap,
            History,
            Info,
            KeyRound,
            Landmark,
            Languages,
            Layers,
            LayoutDashboard,
            Lightbulb,
            ListChecks,
            Lock,
            LockKeyhole,
            LogIn,
            LogOut,
            Mail,
            Menu,
            MessageCircle,
            Minus,
            Monitor,
            MonitorSmartphone,
            Moon,
            NotebookPen,
            Palette,
            PanelLeftClose,
            PanelLeftOpen,
            Paperclip,
            Pencil,
            Percent,
            Play,
            Plus,
            Radar,
            RotateCcw,
            Save,
            Scale,
            Search,
            Send,
            Settings,
            Shapes,
            ShieldAlert,
            ShieldCheck,
            ShieldX,
            Sparkles,
            Square,
            Star,
            Sun,
            Target,
            Timer,
            Trash2,
            TrendingDown,
            TrendingUp,
            TriangleAlert,
            Trophy,
            Upload,
            UserCheck,
            UserCog,
            UserPlus,
            UserRound,
            Users,
            UserX,
            WandSparkles,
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
