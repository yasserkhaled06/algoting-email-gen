import React, { useState } from 'react';
import { useAuthStore } from '../store/auth';
import { useNavigate } from 'react-router-dom';
import { LucideMail, LucideLock, LucideArrowRight, LucideLoader2 } from 'lucide-react';

const Login = () => {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const { login, loading, error } = useAuthStore();
    const navigate = useNavigate();

    const handleSubmit = async (e) => {
        e.preventDefault();
        const success = await login(email, password);
        if (success) {
            navigate('/');
        }
    };

    return (
        <div className="min-h-screen flex items-center justify-center p-6 bg-slate-950 overflow-hidden relative">
            {/* Decorative background elements */}
            <div className="absolute top-0 right-0 w-[500px] h-[500px] bg-primary-500/10 rounded-full blur-[120px] -mr-64 -mt-64"></div>
            <div className="absolute bottom-0 left-0 w-[500px] h-[500px] bg-accent-500/10 rounded-full blur-[120px] -ml-64 -mb-64"></div>

            <div className="w-full max-w-md relative">
                <div className="text-center mb-10">
                    <div className="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-tr from-primary-500 to-accent-500 shadow-2xl shadow-primary-500/20 mb-6">
                        <span className="text-3xl font-bold text-white uppercase tracking-tighter">AG</span>
                    </div>
                    <h1 className="text-3xl font-bold text-white tracking-tight">Bienvenue</h1>
                    <p className="text-slate-400 mt-2">Connectez-vous à Antigravity Web Admin</p>
                </div>

                <div className="glass p-8 rounded-3xl border border-white/10 shadow-2xl">
                    {error && (
                        <div className="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                            {error}
                        </div>
                    )}

                    <form onSubmit={handleSubmit} className="space-y-5">
                        <div>
                            <label className="block text-sm font-medium text-slate-300 mb-2 ml-1">Email professionnel</label>
                            <div className="relative group">
                                <div className="absolute inset-y-0 left-0 pl-1 flex items-center pointer-events-none transition-all duration-300 group-focus-within:text-primary-400 text-slate-500">
                                    <LucideMail className="w-5 h-5 ml-3" />
                                </div>
                                <input
                                    type="email"
                                    required
                                    value={email}
                                    onChange={(e) => setEmail(e.target.value)}
                                    className="w-full bg-white/5 border border-white/10 rounded-2xl py-3 pl-12 pr-4 text-white placeholder-slate-500 outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500/50 transition-all duration-300"
                                    placeholder="admin@antigravity.fr"
                                />
                            </div>
                        </div>

                        <div>
                            <label className="block text-sm font-medium text-slate-300 mb-2 ml-1">Mot de passe</label>
                            <div className="relative group">
                                <div className="absolute inset-y-0 left-0 pl-1 flex items-center pointer-events-none transition-all duration-300 group-focus-within:text-primary-400 text-slate-500">
                                    <LucideLock className="w-5 h-5 ml-3" />
                                </div>
                                <input
                                    type="password"
                                    required
                                    value={password}
                                    onChange={(e) => setPassword(e.target.value)}
                                    className="w-full bg-white/5 border border-white/10 rounded-2xl py-3 pl-12 pr-4 text-white placeholder-slate-500 outline-none focus:ring-2 focus:ring-primary-500/50 focus:border-primary-500/50 transition-all duration-300"
                                    placeholder="••••••••"
                                />
                            </div>
                        </div>

                        <button
                            type="submit"
                            disabled={loading}
                            className="w-full group relative overflow-hidden inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-primary-600 to-primary-500 px-8 py-4 text-sm font-bold text-white shadow-xl transition-all duration-300 hover:scale-[1.02] hover:shadow-primary-500/25 active:scale-[0.98] disabled:opacity-50 disabled:hover:scale-100"
                        >
                            {loading ? (
                                <LucideLoader2 className="w-5 h-5 animate-spin" />
                            ) : (
                                <>
                                    Se connecter
                                    <LucideArrowRight className="ml-2 w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" />
                                </>
                            )}
                        </button>
                    </form>
                </div>

                <div className="mt-8 text-center text-slate-500 text-sm">
                    © {new Date().getFullYear()} Web Antigravity. Tous droits réservés.
                </div>
            </div>
        </div>
    );
};

export default Login;
