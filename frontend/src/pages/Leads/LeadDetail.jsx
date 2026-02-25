import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';
import { useLeadStore } from '../../store/leads';
import {
    LucideChevronLeft,
    LucidePhone,
    LucideCalendar,
    LucideMail,
    LucideMapPin,
    LucideClock,
    LucideInfo,
    LucideMessageSquare,
    LucideSend,
    LucideCheckCircle2,
    LucideAlertCircle,
    LucideTrash2
} from 'lucide-react';

const LeadDetail = () => {
    const { id } = useParams();
    const { currentLead, loading, fetchLead, recordCall, scheduleAppointment } = useLeadStore();
    const [activeTab, setActiveTab] = useState('timeline');

    // Call Log State
    const [showCallModal, setShowCallModal] = useState(false);
    const [callData, setCallData] = useState({ outcome: 'pas de réponse', note: '', call_time: new Date().toISOString().slice(0, 16) });

    useEffect(() => {
        fetchLead(id);
    }, [id, fetchLead]);

    if (loading || !currentLead) {
        return (
            <div className="flex items-center justify-center h-64">
                <LucideClock className="w-8 h-8 text-primary-500 animate-spin" />
            </div>
        );
    }

    const timeline = [
        ...(currentLead.calls || []).map(c => ({ ...c, type: 'call', date: c.call_time })),
        ...(currentLead.emails || []).map(e => ({ ...e, type: 'email', date: e.created_at })),
        ...(currentLead.appointments || []).map(a => ({ ...a, type: 'appointment', date: a.scheduled_at })),
    ].sort((a, b) => new Date(b.date) - new Date(a.date));

    return (
        <div className="space-y-6 animate-in fade-in slide-in-from-right-4 duration-700">
            <header className="flex items-center justify-between">
                <div className="flex items-center">
                    <Link to="/leads" className="mr-4 p-2 rounded-xl bg-white/5 border border-white/10 text-slate-400 hover:text-white transition-all">
                        <LucideChevronLeft className="w-6 h-6" />
                    </Link>
                    <div>
                        <h1 className="text-3xl font-bold text-white tracking-tight">{currentLead.first_name} {currentLead.last_name}</h1>
                        <p className="text-slate-400">Lead #{currentLead.id} • {currentLead.source}</p>
                    </div>
                </div>
                <div className="flex gap-3">
                    <button className="px-4 py-2 rounded-xl border border-red-500/20 text-red-400 hover:bg-red-500/10 transition-all font-medium flex items-center">
                        <LucideTrash2 className="w-4 h-4 mr-2" /> Supprimer
                    </button>
                    <span className={`px-4 py-2 rounded-xl font-bold uppercase tracking-widest border ${currentLead.status === 'nouveau' ? 'text-blue-400 bg-blue-500/10 border-blue-500/20' :
                            currentLead.status === 'intéressé' ? 'text-emerald-400 bg-emerald-500/10 border-emerald-500/20' :
                                'text-slate-400 bg-slate-500/10 border-slate-500/20'
                        }`}>
                        {currentLead.status}
                    </span>
                </div>
            </header>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {/* Left Column: Info Card */}
                <div className="space-y-6">
                    <div className="glass p-6 rounded-3xl border border-white/10">
                        <h3 className="text-lg font-bold text-white mb-6 flex items-center">
                            <LucideInfo className="mr-2 w-5 h-5 text-primary-400" /> Coordonnées
                        </h3>
                        <div className="space-y-4">
                            <div className="bg-white/5 p-4 rounded-2xl flex items-center overflow-hidden">
                                <div className="p-3 rounded-xl bg-primary-500/10 text-primary-400 mr-4">
                                    <LucideMail className="w-5 h-5" />
                                </div>
                                <div className="overflow-hidden">
                                    <p className="text-xs text-slate-500 uppercase font-bold tracking-widest">Email</p>
                                    <p className="text-white font-medium truncate">{currentLead.email}</p>
                                </div>
                            </div>
                            <div className="bg-white/5 p-4 rounded-2xl flex items-center">
                                <div className="p-3 rounded-xl bg-emerald-500/10 text-emerald-400 mr-4">
                                    <LucidePhone className="w-5 h-5" />
                                </div>
                                <div>
                                    <p className="text-xs text-slate-500 uppercase font-bold tracking-widest">Téléphone</p>
                                    <p className="text-white font-medium">{currentLead.phone}</p>
                                </div>
                            </div>
                            <div className="bg-white/5 p-4 rounded-2xl flex items-center">
                                <div className="p-3 rounded-xl bg-amber-500/10 text-amber-500 mr-4">
                                    <LucideMapPin className="w-5 h-5" />
                                </div>
                                <div>
                                    <p className="text-xs text-slate-500 uppercase font-bold tracking-widest">Provenance</p>
                                    <p className="text-white font-medium">{currentLead.source}</p>
                                </div>
                            </div>
                        </div>

                        <div className="mt-8">
                            <div className="flex items-center justify-between mb-2">
                                <p className="text-xs font-bold uppercase tracking-widest text-slate-500">Consentement Email</p>
                                {currentLead.consent_email ? (
                                    <span className="text-[10px] font-bold text-emerald-400 flex items-center">
                                        <LucideCheckCircle2 className="w-3 h-3 mr-1" /> RGPD OK
                                    </span>
                                ) : (
                                    <span className="text-[10px] font-bold text-red-400 flex items-center">
                                        <LucideAlertCircle className="w-3 h-3 mr-1" /> REFUSÉ
                                    </span>
                                )}
                            </div>
                            <p className="text-xs text-slate-400 italic">Inscrit le {new Date(currentLead.created_at).toLocaleDateString('fr-FR')}</p>
                        </div>
                    </div>

                    <div className="glass p-6 rounded-3xl border border-white/10">
                        <h3 className="text-lg font-bold text-white mb-4">Notes internes</h3>
                        <div className="bg-white/5 p-4 rounded-2xl text-slate-400 text-sm leading-relaxed">
                            {currentLead.notes || "Aucune note particulière."}
                        </div>
                    </div>
                </div>

                {/* Right Column: Timeline & Actions */}
                <div className="lg:col-span-2 space-y-6">
                    {/* Quick Actions */}
                    <div className="flex gap-4 overflow-x-auto pb-2 scrollbar-hide">
                        <button
                            onClick={() => setShowCallModal(true)}
                            className="flex-shrink-0 flex items-center px-6 py-4 rounded-2xl glass border-primary-500/20 text-primary-400 hover:bg-primary-500 hover:text-white hover:border-primary-500 transition-all font-bold"
                        >
                            <LucidePhone className="w-5 h-5 mr-3" /> Enregistrer un Appel
                        </button>
                        <button className="flex-shrink-0 flex items-center px-6 py-4 rounded-2xl glass border-emerald-500/20 text-emerald-400 hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all font-bold">
                            <LucideCalendar className="w-5 h-5 mr-3" /> Fixer un RDV
                        </button>
                        <button className="flex-shrink-0 flex items-center px-6 py-4 rounded-2xl glass border-purple-500/20 text-purple-400 hover:bg-purple-500 hover:text-white hover:border-purple-500 transition-all font-bold">
                            <LucideSend className="w-5 h-5 mr-3" /> Envoyer un Email
                        </button>
                    </div>

                    {/* Timeline Tab Content */}
                    <div className="glass rounded-3xl border border-white/10 overflow-hidden">
                        <div className="flex border-b border-white/10">
                            <button
                                className={`flex-1 px-8 py-4 font-bold text-sm tracking-widest uppercase transition-all ${activeTab === 'timeline' ? 'text-primary-400 border-b-2 border-primary-500 bg-primary-500/5' : 'text-slate-500 hover:text-slate-300'}`}
                                onClick={() => setActiveTab('timeline')}
                            >
                                Journal d'activité
                            </button>
                        </div>

                        <div className="p-8">
                            <div className="relative">
                                {/* Vertical line mapping */}
                                <div className="absolute left-6 top-4 bottom-4 w-px bg-slate-800"></div>

                                <div className="space-y-8">
                                    {timeline.map((item, idx) => (
                                        <div key={idx} className="relative pl-16 group">
                                            <div className={`absolute left-0 top-1 w-12 h-12 rounded-2xl flex items-center justify-center z-10 shadow-lg transition-transform group-hover:scale-110 ${item.type === 'call' ? 'bg-blue-500/20 text-blue-400' :
                                                    item.type === 'email' ? 'bg-purple-500/20 text-purple-400' :
                                                        'bg-emerald-500/20 text-emerald-400'
                                                }`}>
                                                {item.type === 'call' ? <LucidePhone className="w-6 h-6" /> :
                                                    item.type === 'email' ? <LucideMail className="w-6 h-6" /> :
                                                        <LucideCalendar className="w-6 h-6" />}
                                            </div>

                                            <div className="p-4 rounded-2xl bg-white/5 border border-white/5 group-hover:bg-white/10 transition-all">
                                                <div className="flex justify-between items-start mb-2">
                                                    <h4 className="font-bold text-white capitalize">
                                                        {item.type === 'call' ? `Appel : ${item.outcome}` :
                                                            item.type === 'email' ? `Email : ${item.subject}` :
                                                                `Rendez-vous : ${item.status}`}
                                                    </h4>
                                                    <span className="text-xs text-slate-500">
                                                        {new Date(item.date).toLocaleDateString('fr-FR', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' })}
                                                    </span>
                                                </div>
                                                <p className="text-sm text-slate-400 leading-relaxed">
                                                    {item.note || item.body || (item.location && `Lieu : ${item.location}`)}
                                                </p>
                                            </div>
                                        </div>
                                    ))}
                                    {timeline.length === 0 && (
                                        <div className="text-center py-12">
                                            <LucideMessageSquare className="w-12 h-12 text-slate-800 mx-auto mb-4" />
                                            <p className="text-slate-500">Aucune activité enregistrée.</p>
                                        </div>
                                    )}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Basic Call Modal (Simplifié pour l'exemple) */}
            {showCallModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-6 bg-slate-950/80 backdrop-blur-sm">
                    <div className="glass w-full max-w-lg p-8 rounded-3xl border-white/20 shadow-2xl animate-in zoom-in-95 duration-200">
                        <h2 className="text-2xl font-bold text-white mb-6">Compte-rendu d'appel</h2>
                        <div className="space-y-4">
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Issue de l'appel</label>
                                <select
                                    className="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 text-white outline-none focus:ring-2 focus:ring-primary-500/30"
                                    value={callData.outcome}
                                    onChange={(e) => setCallData({ ...callData, outcome: e.target.value })}
                                >
                                    <option value="pas de réponse">Pas de réponse</option>
                                    <option value="intéressé">Intéressé (Déclenche relances)</option>
                                    <option value="pas intéressé">Pas intéressé</option>
                                    <option value="à rappeler">À rappeler</option>
                                </select>
                            </div>
                            <div>
                                <label className="block text-xs font-bold uppercase tracking-widest text-slate-500 mb-2">Notes</label>
                                <textarea
                                    className="w-full bg-slate-900 border border-white/10 rounded-xl py-3 px-4 text-white outline-none focus:ring-2 focus:ring-primary-500/30 min-h-[120px]"
                                    placeholder="Points clés abordés..."
                                    value={callData.note}
                                    onChange={(e) => setCallData({ ...callData, note: e.target.value })}
                                />
                            </div>
                            <div className="flex gap-4 pt-4">
                                <button
                                    onClick={() => setShowCallModal(false)}
                                    className="flex-1 py-3 px-6 rounded-xl text-slate-400 hover:text-white hover:bg-white/5 transition-all font-bold"
                                >
                                    Annuler
                                </button>
                                <button
                                    onClick={async () => {
                                        await recordCall(currentLead.id, callData);
                                        setShowCallModal(false);
                                    }}
                                    className="flex-1 py-3 px-6 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-lg shadow-primary-900/20 transition-all transition-all"
                                >
                                    Enregistrer
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
};

export default LeadDetail;
