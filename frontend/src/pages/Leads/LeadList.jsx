import React, { useEffect, useState } from 'react';
import { useLeadStore } from '../../store/leads';
import {
    LucideSearch,
    LucideFilter,
    LucidePlus,
    LucidePhone,
    LucideMail,
    LucideUsers,
    LucideChevronLeft,
    LucideChevronRight,
    LucideMoreHorizontal
} from 'lucide-react';
import { Link } from 'react-router-dom';

const LeadList = () => {
    const { leads, loading, pagination, fetchLeads } = useLeadStore();
    const [search, setSearch] = useState('');
    const [status, setStatus] = useState('');

    useEffect(() => {
        fetchLeads({ search, status });
    }, [search, status, fetchLeads]);

    return (
        <div className="space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
            <header className="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 className="text-4xl font-extrabold text-white tracking-tight">Leads & Projets</h1>
                    <p className="text-slate-400 mt-1">Gérez vos opportunités et le suivi client.</p>
                </div>
                <button className="inline-flex items-center justify-center px-6 py-3 rounded-2xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-lg shadow-primary-900/20 transition-all duration-200">
                    <LucidePlus className="w-5 h-5 mr-2" /> Nouveau Lead
                </button>
            </header>

            {/* Filters Bar */}
            <div className="flex flex-col md:flex-row gap-4">
                <div className="flex-1 relative group">
                    <LucideSearch className="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500 group-focus-within:text-primary-400 transition-colors" />
                    <input
                        type="text"
                        placeholder="Rechercher un nom, email ou ville..."
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        className="w-full bg-white/5 border border-white/10 rounded-2xl py-3 pl-12 pr-4 text-white placeholder-slate-500 outline-none focus:ring-2 focus:ring-primary-500/30 transition-all"
                    />
                </div>
                <div className="flex items-center gap-2">
                    <LucideFilter className="w-5 h-5 text-slate-500 ml-2" />
                    <select
                        value={status}
                        onChange={(e) => setStatus(e.target.value)}
                        className="bg-white/5 border border-white/10 rounded-2xl py-3 px-6 text-white outline-none focus:ring-2 focus:ring-primary-500/30 transition-all appearance-none cursor-pointer min-w-[160px]"
                    >
                        <option value="" className="bg-slate-900 text-white">Tous les statuts</option>
                        <option value="nouveau" className="bg-slate-900 text-white">Nouveau</option>
                        <option value="contacté" className="bg-slate-900 text-white">Contacté</option>
                        <option value="intéressé" className="bg-slate-900 text-white">Intéressé</option>
                        <option value="converti" className="bg-slate-900 text-white">Converti</option>
                        <option value="perdu" className="bg-slate-900 text-white">Perdu</option>
                    </select>
                </div>
            </div>

            {/* Table Container */}
            <div className="glass rounded-3xl border border-white/10 overflow-hidden shadow-2xl">
                <div className="overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="border-b border-white/5 bg-white/5">
                                <th className="px-6 py-5 text-xs font-bold uppercase tracking-widest text-slate-400">Client / Source</th>
                                <th className="px-6 py-5 text-xs font-bold uppercase tracking-widest text-slate-400">Statut</th>
                                <th className="px-6 py-5 text-xs font-bold uppercase tracking-widest text-slate-400">Contact</th>
                                <th className="px-6 py-5 text-xs font-bold uppercase tracking-widest text-slate-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-white/5">
                            {leads.map((lead) => (
                                <tr key={lead.id} className="hover:bg-white/5 transition-colors group">
                                    <td className="px-6 py-5">
                                        <div className="flex items-center">
                                            <div className="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 flex items-center justify-center text-slate-300 font-bold mr-4 group-hover:from-primary-600 group-hover:to-primary-500 group-hover:text-white transition-all duration-300">
                                                {lead.first_name[0]}{lead.last_name[0]}
                                            </div>
                                            <div>
                                                <h4 className="font-bold text-white text-lg">{lead.first_name} {lead.last_name}</h4>
                                                <p className="text-sm text-slate-500">{lead.source}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-6 py-5">
                                        <span className={`px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest border ${lead.status === 'nouveau' ? 'text-blue-400 bg-blue-500/10 border-blue-500/20' :
                                            lead.status === 'intéressé' ? 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20' :
                                                lead.status === 'contacté' ? 'text-amber-400 bg-amber-500/10 border-amber-500/20' :
                                                    'text-slate-400 bg-slate-500/10 border-slate-500/20'
                                            }`}>
                                            {lead.status}
                                        </span>
                                    </td>
                                    <td className="px-6 py-5">
                                        <div className="flex flex-col gap-1">
                                            <div className="flex items-center text-sm text-slate-300">
                                                <LucideMail className="w-3.5 h-3.5 mr-2 text-primary-400" />
                                                {lead.email}
                                            </div>
                                            <div className="flex items-center text-sm text-slate-500">
                                                <LucidePhone className="w-3.5 h-3.5 mr-2 text-slate-600" />
                                                {lead.phone}
                                            </div>
                                        </div>
                                    </td>
                                    <td className="px-6 py-5 text-right">
                                        <Link
                                            to={`/leads/${lead.id}`}
                                            className="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/5 border border-white/5 text-slate-400 hover:text-white hover:bg-primary-500 transition-all"
                                        >
                                            <LucideMoreHorizontal className="w-5 h-5" />
                                        </Link>
                                    </td>
                                </tr>
                            ))}
                            {leads.length === 0 && !loading && (
                                <tr>
                                    <td colSpan="4" className="px-6 py-20 text-center">
                                        <div className="max-w-xs mx-auto">
                                            <LucideUsers className="w-16 h-16 text-slate-800 mx-auto mb-4" />
                                            <p className="text-slate-400">Aucun lead trouvé avec ces critères.</p>
                                        </div>
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Pagination */}
                {pagination && pagination.last_page > 1 && (
                    <div className="px-6 py-4 border-t border-white/5 flex items-center justify-between">
                        <p className="text-sm text-slate-500">
                            Affichage de <span className="text-white font-medium">{leads.length}</span> leads sur <span className="text-white font-medium">{pagination.total}</span>
                        </p>
                        <div className="flex items-center gap-2">
                            <button
                                onClick={() => fetchLeads({ search, status, page: pagination.current_page - 1 })}
                                disabled={pagination.current_page === 1}
                                className="p-2 rounded-lg border border-white/10 text-slate-400 hover:text-white disabled:opacity-30 transition-all"
                            >
                                <LucideChevronLeft className="w-5 h-5" />
                            </button>
                            <button
                                onClick={() => fetchLeads({ search, status, page: pagination.current_page + 1 })}
                                disabled={pagination.current_page === pagination.last_page}
                                className="p-2 rounded-lg border border-white/10 text-slate-400 hover:text-white disabled:opacity-30 transition-all"
                            >
                                <LucideChevronRight className="w-5 h-5" />
                            </button>
                        </div>
                    </div>
                )}
            </div>
        </div>
    );
};

export default LeadList;
