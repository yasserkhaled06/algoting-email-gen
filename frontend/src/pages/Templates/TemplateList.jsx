import React, { useEffect, useState } from 'react';
import { useTemplateStore } from '../../store/templates';
import { LucideSettings, LucidePlus, LucideEdit3, LucideEye, LucideTrash2, LucideMail } from 'lucide-react';

const TemplateList = () => {
    const { templates, loading, fetchTemplates } = useTemplateStore();

    useEffect(() => {
        fetchTemplates();
    }, [fetchTemplates]);

    return (
        <div className="space-y-8 animate-in fade-in duration-700">
            <header className="flex justify-between items-center">
                <div>
                    <h1 className="text-4xl font-extrabold text-white tracking-tight">Templates Email</h1>
                    <p className="text-slate-400 mt-1">Automatisez vos communications avec style.</p>
                </div>
                <button className="px-6 py-3 rounded-2xl bg-accent-600 hover:bg-accent-500 text-white font-bold shadow-lg shadow-accent-900/20 transition-all duration-200 flex items-center">
                    <LucidePlus className="w-5 h-5 mr-2" /> Nouveau Template
                </button>
            </header>

            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {templates.map((template) => (
                    <div key={template.id} className="glass p-6 rounded-3xl border border-white/10 flex flex-col group">
                        <div className="flex justify-between items-start mb-4">
                            <div className={`p-3 rounded-2xl bg-white/5 text-slate-400`}>
                                <LucideMail className="w-6 h-6" />
                            </div>
                            <span className="text-[10px] font-bold text-slate-500 bg-white/5 px-2 py-1 rounded-lg uppercase tracking-widest">
                                v{template.version} • {template.category}
                            </span>
                        </div>

                        <h3 className="text-xl font-bold text-white mb-2 group-hover:text-primary-400 transition-colors">{template.name}</h3>
                        <p className="text-sm text-slate-500 mb-6 line-clamp-2">{template.subject}</p>

                        <div className="mt-auto flex items-center justify-between pt-4 border-t border-white/5">
                            <div className="flex -space-x-2">
                                {template.variables_json?.map((v, i) => (
                                    <span key={i} className="hidden" />
                                ))}
                                <span className="text-xs text-slate-500">{template.variables_json?.length || 0} variables</span>
                            </div>
                            <div className="flex gap-2">
                                <button className="p-2 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-primary-500/20 transition-all">
                                    <LucideEye className="w-4 h-4" />
                                </button>
                                <button className="p-2 rounded-xl bg-white/5 text-slate-400 hover:text-white hover:bg-accent-500/20 transition-all">
                                    <LucideEdit3 className="w-4 h-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                ))}
                {templates.length === 0 && !loading && (
                    <div className="col-span-full py-20 text-center">
                        <LucideSettings className="w-16 h-16 text-slate-800 mx-auto mb-4" />
                        <p className="text-slate-400">Aucun template enregistré.</p>
                    </div>
                )}
            </div>
        </div>
    );
};

export default TemplateList;
