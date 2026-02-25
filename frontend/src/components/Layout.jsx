import React from 'react';
import { useAuthStore } from '../store/auth';
import { LucideLayoutDashboard, LucideUsers, LucideMail, LucideCalendar, LucideLogOut, LucideSettings } from 'lucide-react';
import { NavLink } from 'react-router-dom';

const Layout = ({ children }) => {
    const { user, logout } = useAuthStore();

    const navigation = [
        { name: 'Tableau de bord', href: '/', icon: LucideLayoutDashboard },
        { name: 'Leads / Chantiers', href: '/leads', icon: LucideUsers },
        { name: 'Relances', href: '/reminders', icon: LucideCalendar },
        { name: 'Templates Email', href: '/templates', icon: LucideSettings },
        { name: 'Logs Emails', href: '/emails', icon: LucideMail },
    ];

    return (
        <div className="flex h-screen bg-slate-950 text-slate-200 overflow-hidden font-sans">
            {/* Sidebar */}
            <aside className="w-64 glass border-r border-white/10 flex flex-col">
                <div className="p-6">
                    <h1 className="text-2xl font-bold bg-gradient-to-r from-primary-400 to-accent-400 bg-clip-text text-transparent">
                        Antigravity
                    </h1>
                    <p className="text-xs text-slate-400 mt-1 uppercase tracking-widest">Web Admin</p>
                </div>

                <nav className="flex-1 px-4 space-y-2 mt-4">
                    {navigation.map((item) => (
                        <NavLink
                            key={item.name}
                            to={item.href}
                            className={({ isActive }) => `
                flex items-center px-4 py-3 rounded-xl transition-all duration-200
                ${isActive
                                    ? 'bg-primary-500/20 text-primary-400 border border-primary-500/30'
                                    : 'text-slate-400 hover:bg-white/5 hover:text-white'}
              `}
                        >
                            <item.icon className="w-5 h-5 mr-3" />
                            <span className="font-medium">{item.name}</span>
                        </NavLink>
                    ))}
                </nav>

                <div className="p-4 mt-auto">
                    <div className="p-4 rounded-2xl bg-white/5 border border-white/10">
                        <div className="flex items-center mb-4">
                            <div className="w-10 h-10 rounded-full bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-bold">
                                {user?.name?.charAt(0)}
                            </div>
                            <div className="ml-3 overflow-hidden">
                                <p className="text-sm font-semibold truncate">{user?.name}</p>
                                <p className="text-xs text-slate-400 truncate">{user?.role}</p>
                            </div>
                        </div>
                        <button
                            onClick={logout}
                            className="w-full flex items-center justify-center px-4 py-2 rounded-xl text-sm font-medium text-slate-400 hover:text-white hover:bg-red-500/20 hover:text-red-400 transition-all duration-200"
                        >
                            <LucideLogOut className="w-4 h-4 mr-2" />
                            Déconnexion
                        </button>
                    </div>
                </div>
            </aside>

            {/* Main Content */}
            <main className="flex-1 overflow-y-auto bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-slate-900 via-slate-950 to-slate-950">
                <div className="p-8">
                    {children}
                </div>
            </main>
        </div>
    );
};

export default Layout;
