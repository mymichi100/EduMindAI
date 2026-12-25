import Alpine from 'alpinejs';
import { aiAssistant } from './ai-assistant';
import { activityPlanner } from './activity-planner';
import { guestAssistant } from './guest-assistant';
import { whatsappInbox } from './whatsapp-inbox';
import { initNavigation } from './navigation';
import { initMaterialTimer, stopMaterialTimer } from './material-timer';
import { studyPlanner } from './study-planner';
import { initTurbo } from './turbo';
import {
    Activity,
    Atom,
    AlarmClock,
    ArrowDown,
    ArrowLeft,
    ArrowRight,
    ArrowUpRight,
    Award,
    BadgeCheck,
    Ban,
    Bell,
    BellRing,
    Bookmark,
    BookMarked,
    BookOpen,
    BookOpenCheck,
    BookOpenText,
    Bot,
    BrainCircuit,
    Briefcase,
    Calculator,
    Calendar,
    CalendarCheck,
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
    CircleDot,
    CircleX,
    Clock,
    ClipboardCheck,
    ClipboardList,
    CloudCheck,
    Copy,
    Cpu,
    Database,
    Dna,
    Download,
    ExternalLink,
    Eye,
    EyeOff,
    FileQuestion,
    FileText,
    Filter,
    Flag,
    FlaskConical,
    FolderOpen,
    Headset,
    Globe2,
    GraduationCap,
    History,
    Hourglass,
    Inbox,
    Info,
    KeyRound,
    Landmark,
    Languages,
    Layers,
    LayoutDashboard,
    Library,
    Lightbulb,
    List,
    ListChecks,
    Lock,
    LockKeyhole,
    LogIn,
    LogOut,
    Mail,
    MailCheck,
    MailWarning,
    Megaphone,
    Menu,
    MessageCircle,
    MessageSquareText,
    MessageSquareWarning,
    MessagesSquare,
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
    PencilLine,
    Phone,
    Percent,
    Play,
    Plus,
    Radar,
    RefreshCw,
    RotateCcw,
    Save,
    Scale,
    Search,
    SearchX,
    Send,
    Settings,
    Settings2,
    Shapes,
    SlidersHorizontal,
    ShieldAlert,
    ShieldCheck,
    ShieldX,
    SignalHigh,
    Sparkles,
    Square,
    Star,
    Sun,
    Tags,
    Target,
    Timer,
    Trash2,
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
    Webhook,
    X,
    createIcons,
} from 'lucide';

window.Alpine = Alpine;
// Turbo Drive didaftarkan sebelum Alpine agar hook `turbo:load` sudah siap
// ketika Alpine pertama kali dijalankan di bawah.
initTurbo();
initNavigation();
Alpine.data('aiAssistant', aiAssistant);
Alpine.data('activityPlanner', activityPlanner);
Alpine.data('guestAssistant', guestAssistant);
Alpine.data('studyPlanner', studyPlanner);
Alpine.data('whatsappInbox', whatsappInbox);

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

// Pencatat waktu baca materi: mulai ulang pada setiap halaman materi, dan
// hentikan sebelum halaman disimpan Turbo sebagai snapshot.
document.addEventListener('turbo:load', initMaterialTimer);
document.addEventListener('turbo:before-cache', stopMaterialTimer);

const renderIcons = () =>
    createIcons({
        icons: {
            Activity,
            Atom,
            AlarmClock,
            ArrowDown,
            ArrowLeft,
            ArrowRight,
            ArrowUpRight,
            Award,
            BadgeCheck,
            Ban,
            Bell,
            BellRing,
            Bookmark,
            BookMarked,
            BookOpen,
            BookOpenCheck,
            BookOpenText,
            Bot,
            BrainCircuit,
            Briefcase,
            Calculator,
            Calendar,
            CalendarCheck,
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
            CircleDot,
            CircleX,
            Clock,
            ClipboardCheck,
            ClipboardList,
            CloudCheck,
            Copy,
            Cpu,
            Database,
            Dna,
            Download,
            ExternalLink,
            Eye,
            EyeOff,
            FileQuestion,
            FileText,
            Filter,
            Flag,
            FlaskConical,
            FolderOpen,
            Headset,
            Globe2,
            GraduationCap,
            History,
            Hourglass,
            Inbox,
            Info,
            KeyRound,
            Landmark,
            Languages,
            Layers,
            LayoutDashboard,
            Library,
            Lightbulb,
            List,
            ListChecks,
            Lock,
            LockKeyhole,
            LogIn,
            LogOut,
            Mail,
            MailCheck,
            MailWarning,
            Megaphone,
            Menu,
            MessageCircle,
            MessageSquareText,
            MessageSquareWarning,
            MessagesSquare,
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
            PencilLine,
            Phone,
            Percent,
            Play,
            Plus,
            Radar,
            RefreshCw,
            RotateCcw,
            Save,
            Scale,
            Search,
            SearchX,
            Send,
            Settings,
            Settings2,
            Shapes,
            SlidersHorizontal,
            ShieldAlert,
            ShieldCheck,
            ShieldX,
            SignalHigh,
            Sparkles,
            Square,
            Star,
            Sun,
            Tags,
            Target,
            Timer,
            Trash2,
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
            Webhook,
            X,
        },
        attrs: {
            'stroke-width': '1.75',
            'aria-hidden': 'true',
        },
    });

// Dipakai halaman yang menambahkan ikon secara dinamis (mis. chat AI).
window.EduMindIcons = { refresh: renderIcons };

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderIcons);
} else {
    renderIcons();
}
