@extends('layouts.app')

@section('title', 'Contact Studio — TALAL Fantasy')

@section('content')
    <section class="py-9 px-4 sm:px-6 halftone-soft min-h-[70vh]">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-7 anim-slide-up">
                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#27B5B0] border-[2px] border-[#111111] shadow-[2px_2px_0px_0px_#111111] font-mono text-[10px] font-extrabold uppercase -rotate-1 mb-1.5">
                    SAY HI!
                </span>
                <h1 class="font-display text-4xl sm:text-5xl text-[#111111]">
                    Contact Our Ink Crew
                </h1>
                <p class="mt-1.5 text-sm font-bold text-[#111111]/80 max-w-md mx-auto">
                    Questions about sizing, custom artwork files, bulk drops, or your order? Drop us a message!
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-7">
                    <x-comic-card padding="p-6 sm:p-8">
                        <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label for="name" class="block text-sm font-extrabold mb-1">Your Name *</label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                       class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-extrabold mb-1">Email *</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                       class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">
                            </div>
                            <div>
                                <label for="subject" class="block text-sm font-extrabold mb-1">Subject</label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}"
                                       placeholder="Order question, bulk drop, artwork help..."
                                       class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">
                            </div>
                            <div>
                                <label for="message" class="block text-sm font-extrabold mb-1">Message *</label>
                                <textarea name="message" id="message" rows="5" required
                                          class="w-full px-4 py-2.5 rounded-xl border-[3px] border-[#111111] bg-[#FFFDF7] font-bold focus:outline-none focus:ring-2 focus:ring-[#27B5B0]">{{ old('message') }}</textarea>
                            </div>
                            <x-comic-button type="submit" variant="crimson" size="lg" class="w-full">
                                Send Message →
                            </x-comic-button>
                        </form>
                    </x-comic-card>
                </div>

                <div class="md:col-span-5 space-y-5">
                    <x-comic-card bg="bg-[#FFD166]" padding="p-6" class="rotate-1">
                        <h3 class="font-display text-3xl text-[#111111] mb-2">Artwork Tips</h3>
                        <ul class="space-y-2 text-sm font-bold text-[#111111]/85">
                            <li>✓ Use transparent PNG files</li>
                            <li>✓ Keep resolution at 300 DPI if possible</li>
                            <li>✓ Max upload size: 5MB</li>
                            <li>✓ Avoid super thin hairlines</li>
                        </ul>
                    </x-comic-card>

                    <x-comic-card bg="bg-[#27B5B0]" padding="p-6" class="-rotate-1">
                        <h3 class="font-display text-3xl text-[#111111] mb-2">Shipping &amp; COD</h3>
                        <p class="text-sm font-bold text-[#111111]/85 leading-relaxed">
                            We print every piece to order in Morocco. Expect delivery in 2–4 business days with Cash on Delivery available nationwide.
                        </p>
                    </x-comic-card>
                </div>
            </div>
        </div>
    </section>
@endsection
