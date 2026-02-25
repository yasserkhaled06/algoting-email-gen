import React, { useEffect, useState } from 'react';
import client from '../api/client';
import {
    LucideUsers,
    LucideMail,
    LucideCalendar,
    LucideArrowUpRight,
    LucideCheckCircle2,
    LucideClock,
    LucideAlertCircle
} from 'lucide-react';
import { Link } from 'react-router-dom';

const DashboardCard = ({ title, value, icon: Icon, colorClass, trend }) => (
    <div className="glass p-6 rounded-3xl border border-white/10 shadow-lg group">
        <div className="flex justify-between items-start mb-4">
            <div className={`p-3 rounded-2xl ${colorClass} bg-opacity-20`}>
                <Icon className={`w-6 h-6 ${colorClass.replace('bg-', 'text-')}`} />
            </div>
            {trend && (
                <span className="text-xs font-bold text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded-lg">
                    {trend}
                </span>
            )}
        </div>
        <h3 className="text-slate-400 font-medium text-sm mb-1">{title}</h3>
        <p className="text-3xl font-bold text-white">{value}</p>
    </div>
);

const Dashboard = () => {
    const [stats, setStats] = useState(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchStats = async () => {
            try {
                const response = await client.get('/dashboard/stats');
                setStats(response.data);
            } catch (e) {
                console.error(e);
            } finally {
                setLoading(false);
            }
        };
        fetchStats();
    }, []);

    if (loading) return (
        <div className="flex items-center justify-center h-64">
            <LucideClock className="w-8 h-8 text-primary-500 animate-spin" />
        </div>
    );

    return (
        <div className="space-y-8 animate-in fade-in duration-700">
            <header className="flex justify-between items-end">
                <div>
                    <h1 className="text-4xl font-extrabold text-white tracking-tight">Tableau de Bord</h1>
                    <p className="text-slate-400 mt-2">Vue d'ensemble de vos leads et communications.</p>
                </div>
            </header>

            {/* Stats Grid */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <DashboardCard
                    title="Total Leads"
                    value={stats?.leads?.total || 0}
                    icon={LucideUsers}
                    colorClass="bg-blue-500"
                />
                <DashboardCard
                    title="Relances Aujourd'hui"
                    value={stats?.reminders?.due_today || 0}
                    icon={LucideCalendar}
                    colorClass="bg-amber-500"
                />
                <DashboardCard
                    title="Emails envoyés (24h)"
                    value={stats?.emails?.sent_today || 0}
                    icon={LucideMail}
                    colorClass="bg-emerald-500"
                />
                <DashboardCard
                    title="Échecs permanents"
                    value={stats?.emails?.failed || 0}
                    icon={LucideAlertCircle}
                    colorClass="bg-red-500"
                />
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {/* Recent Leads */}
                <div className="glass p-8 rounded-3xl border border-white/10">
                    <div className="flex justify-between items-center mb-6">
                        <h2 className="text-xl font-bold text-white">Leads récents</h2>
                        <Link to="/leads" className="text-sm font-semibold text-primary-400 hover:text-primary-300 flex items-center">
                            Voir tout <LucideArrowUpRight className="ml-1 w-4 h-4" />
                        </Link>
                    </div>
                    <div className="space-y-4">
                        {stats?.leads?.recent?.map((lead) => (
                            <div key={lead.id} className="p-4 rounded-2xl bg-white/5 border border-white/5 hover:bg-white/10 transition-all duration-200 flex items-center justify-between group">
                                <div className="flex items-center">
                                    <div className="w-10 h-10 rounded-xl bg-slate-800 flex items-center justify-center text-slate-300 font-bold mr-4 group-hover:bg-primary-500 group-hover:text-white transition-colors duration-200">
                                        {lead.first_name[0]}{lead.last_name[0]}
                                    </div>
                                    <div>
                                        <h4 className="font-semibold text-white">{lead.first_name} {lead.last_name}</h4>
                                        <p className="text-xs text-slate-400">{lead.source} • {new Date(lead.created_at).toLocaleDateString('fr-FR')}</p>
                                    </div>
                                </div>
                                <span className={`px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider ${lead.status === 'nouveau' ? 'text-blue-400 bg-blue-500/10 border border-blue-500/20' :
                                        lead.status === 'intéressé' ? 'text-emerald-400 bg-emerald-500/10 border border-emerald-500/20' :
                                            'text-slate-400 bg-slate-500/10 border border-slate-500/20'
                                    }`}>
                                    {lead.status}
                                </span>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Upcoming Reminders */}
                <div className="glass p-8 rounded-3xl border border-white/10">
                    <div className="flex justify-between items-center mb-6">
                        <h2 className="text-xl font-bold text-white">Relances à venir</h2>
                        <Link to="/reminders" className="text-sm font-semibold text-primary-400 hover:text-primary-300 flex items-center">
                            Gérer <LucideArrowUpRight className="ml-1 w-4 h-4" />
                        </Link>
                    </div>
                    <div className="space-y-4">
                        {stats?.reminders?.upcoming?.map((reminder) => (
                            <div key={reminder.id} className="p-4 rounded-2xl bg-white/5 border border-white/5 flex items-center justify-between">
                                <div className="flex items-center">
                                    <div className="p-2 rounded-lg bg-amber-500/10 text-amber-500 mr-4">
                                        <LucideClock className="w-5 h-5" />
                                    </div>
                                    <div>
                                        <h4 className="font-semibold text-white">{reminder.lead?.first_name} {reminder.lead?.last_name}</h4>
                                        <p className="text-xs text-slate-400">
                                            {reminder.type} prévu pour le {new Date(reminder.scheduled_for).toLocaleDateString('fr-FR', {
                                                day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit'
                                            })}
                                        </p>
                                    </div>
                                </div>
                                <LucideArrowUpRight className="w-5 h-5 text-slate-600" />
                            </div>
                        ))}
                        {stats?.reminders?.upcoming?.length === 0 && (
                            <div className="text-center py-8">
                                <LucideCheckCircle2 className="w-12 h-12 text-slate-800 mx-auto mb-3" />
                                <p className="text-slate-500 text-sm">Aucune relance programmée.</p>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Dashboard;
