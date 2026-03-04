import React from 'react';
import { GlowCard } from './components/ui/glow-card';
import { Code, Server, Layers } from 'lucide-react';

export default function Home() {
    return (
        <section className="bg-gradient-to-b from-black to-[#160a0a] py-20 min-h-screen">
            <div className="max-w-6xl mx-auto px-6">
                <div className="text-center mb-16">
                    <h2 className="text-4xl font-black text-white mb-4">Our Services</h2>
                    <p className="text-slate-400 max-w-2xl mx-auto">Premium tech solutions powered by modern architecture and design.</p>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <GlowCard glowColor="red" customSize className="w-full min-h-[320px] flex flex-col items-center justify-center text-center">
                        <div className="w-16 h-16 rounded-2xl bg-[#800000]/20 flex items-center justify-center mb-6 text-[#800000] border border-[#800000]/50 z-10">
                            <Code size={32} />
                        </div>
                        <h3 className="text-xl font-bold text-white mb-3 z-10">Frontend Engineering</h3>
                        <p className="text-slate-400 text-sm z-10">Building immersive interfaces with React, Next.js, and Tailwind CSS.</p>
                    </GlowCard>

                    <GlowCard glowColor="purple" customSize className="w-full min-h-[320px] flex flex-col items-center justify-center text-center">
                        <div className="w-16 h-16 rounded-2xl bg-purple-900/20 flex items-center justify-center mb-6 text-purple-500 border border-purple-900/50 z-10">
                            <Server size={32} />
                        </div>
                        <h3 className="text-xl font-bold text-white mb-3 z-10">Backend Systems</h3>
                        <p className="text-slate-400 text-sm z-10">Scalable robust APIs using Node.js, Laravel, and microservices.</p>
                    </GlowCard>

                    <GlowCard glowColor="blue" customSize className="w-full min-h-[320px] flex flex-col items-center justify-center text-center">
                        <div className="w-16 h-16 rounded-2xl bg-blue-900/20 flex items-center justify-center mb-6 text-blue-500 border border-blue-900/50 z-10">
                            <Layers size={32} />
                        </div>
                        <h3 className="text-xl font-bold text-white mb-3 z-10">UI/UX Design</h3>
                        <p className="text-slate-400 text-sm z-10">Modern, glossy, and premium design systems for digital products.</p>
                    </GlowCard>
                </div>
            </div>
        </section>
    );
}
