@extends('layouts.user')

@section('page_title', 'Edit Your Profile')

@section('content')
<div class="max-w-5xl mx-auto" x-data="profileWizard()">
    {{-- Toast Notification --}}
    <div x-show="toast.show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4" class="fixed bottom-6 right-6 z-50 px-5 py-3.5 rounded-2xl shadow-2xl flex items-center gap-3 text-sm font-medium backdrop-blur-lg"
        :class="toast.type === 'success' ? 'bg-green-600/90 text-white' : 'bg-red-600/90 text-white'">
        <svg x-show="toast.type === 'success'" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        <svg x-show="toast.type === 'error'" class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span x-text="toast.message"></span>
    </div>

    {{-- Header with step indicator --}}
    <div class="glass-card p-5 sm:p-6 animate-scale-in mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg sm:text-2xl font-bold">Edit Your Profile</h2>
                <p class="text-sm text-gray-500 dark:text-white/40 mt-1">Build your professional portfolio step by step</p>
            </div>
            <div class="flex gap-2">
                <button @click="showPreview = !showPreview" class="px-4 py-2 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <span x-text="showPreview ? 'Edit Mode' : 'Preview Resume'"></span>
                </button>
                <a href="{{ route('user.profile.resume.pdf') }}" class="px-4 py-2 rounded-xl text-sm font-medium bg-orange-500 text-white hover:bg-orange-600 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download PDF
                </a>
            </div>
        </div>

        {{-- Profile Guide --}}
        <div x-show="!showPreview" class="mb-6">
            <x-user.guide title="Guide" id="profile-edit">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-user.guide-panel title="Building Your Profile" color="blue">
                        Your profile is the foundation of your portfolio. Fill in each section carefully — this information will be used to create your website and PDF resume.
                    </x-user.guide-panel>
                    <x-user.guide-panel title="Step-by-Step Wizard" color="green">
                        Follow the 6 steps: Basic Info → Experience → Education → Skills → Projects → Social Links. You can go back and edit any step anytime.
                    </x-user.guide-panel>
                </div>
                <x-user.guide-panel title="Tips for a Great Profile" color="gray">
                    • Use a professional headshot for your avatar<br>
                    • Write a compelling bio (2-3 sentences about yourself)<br>
                    • Add at least 3 skills with proficiency levels<br>
                    • Include your best projects with links if available<br>
                    • Add social links so people can connect with you
                </x-user.guide-panel>
            </x-user.guide>
        </div>

        {{-- Step tabs --}}
        <div class="flex gap-1 sm:gap-2 overflow-x-auto pb-2" x-show="!showPreview">
            <template x-for="(tab, index) in tabs" :key="tab.key">
                <button @click="currentStep = index" class="flex items-center gap-2 px-3 sm:px-4 py-3 rounded-xl text-xs sm:text-sm font-medium whitespace-nowrap transition-all"
                    :class="currentStep === index ? 'bg-orange-500 text-white shadow-lg shadow-orange-500/25' : 'text-gray-500 dark:text-white/40 hover:bg-gray-100 dark:hover:bg-white/5'">
                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold"
                        :class="currentStep === index ? 'bg-white/20' : (tab.completed ? 'bg-green-500/20 text-green-400' : 'bg-gray-700 dark:bg-white/10')">
                        <template x-if="tab.completed && currentStep !== index && !tab.hasErrors">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="tab.hasErrors && currentStep !== index">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4m0 4h.01"/></svg>
                        </template>
                        <template x-if="(!tab.completed || currentStep === index) && !(tab.hasErrors && currentStep !== index)" x-text="index + 1"></template>
                    </span>
                    <span x-text="tab.label"></span>
                </button>
            </template>
        </div>

        {{-- Tab completion progress --}}
        <div class="flex gap-1 mt-3" x-show="!showPreview">
            <template x-for="(tab, index) in tabs" :key="'bar-' + tab.key">
                <div class="h-1 flex-1 rounded-full transition-all duration-300"
                    :class="tab.completed ? 'bg-green-500' : (currentStep === index ? 'bg-orange-500' : 'bg-gray-500/20')">
                </div>
            </template>
        </div>
    </div>

    {{-- Preview Mode --}}
    <div x-show="showPreview" x-transition class="glass-card p-6 sm:p-10 animate-scale-in">
        <div class="max-w-3xl mx-auto bg-white text-gray-900 rounded-2xl p-8 sm:p-12 shadow-2xl">
            <div class="border-b-2 border-orange-500 pb-6 mb-6">
                <h1 class="text-3xl sm:text-4xl font-bold text-gray-900">{{ $profile->full_name }}</h1>
                @if($profile->profession)
                <p class="text-xl text-orange-600 mt-1 font-medium">{{ $profile->profession }}</p>
                @endif
                <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-600">
                    @if($profile->location)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $profile->location }}
                    </span>
                    @endif
                    @if($profile->phone)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $profile->phone }}
                    </span>
                    @endif
                </div>
            </div>
            @if($profile->bio)
            <div class="mb-8">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-3">About Me</h2>
                <p class="text-gray-700 leading-relaxed">{{ $profile->bio }}</p>
            </div>
            @endif
            @foreach($sections as $section)
            @php $content = $section->content; @endphp
            <div class="mb-8">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-500 mb-4 pb-2 border-b border-gray-200">{{ str_replace('_', ' ', $section->section_type) }}</h2>
                @if(in_array($section->section_type, ['experience', 'education']))
                    <div class="space-y-4">
                        @foreach($content as $item)
                        <div>
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $item['title'] ?? '' }}</h3>
                                    <p class="text-orange-600 text-sm">{{ $item['organization'] ?? '' }}</p>
                                </div>
                                @if(isset($item['period']))
                                <span class="text-sm text-gray-500 whitespace-nowrap">{{ $item['period'] }}</span>
                                @endif
                            </div>
                            @if(isset($item['description']))
                            <p class="text-sm text-gray-600 mt-2 leading-relaxed">{{ $item['description'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @elseif($section->section_type === 'skills')
                    <div class="flex flex-wrap gap-2">
                        @foreach($content as $skill)
                        <span class="px-3 py-1.5 rounded-full text-sm font-medium bg-gray-100 text-gray-800 border border-gray-200">
                            {{ is_array($skill) ? ($skill['name'] ?? '') : $skill }}
                            @if(is_array($skill) && !empty($skill['level']))
                            <span class="text-xs text-gray-500 ml-1">· {{ $skill['level'] }}</span>
                            @endif
                        </span>
                        @endforeach
                    </div>
                @elseif($section->section_type === 'projects')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($content as $project)
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $project['title'] ?? '' }}</h3>
                            @if(isset($project['description']))
                            <p class="text-sm text-gray-600 mt-1">{{ $project['description'] }}</p>
                            @endif
                            @if(isset($project['technologies']))
                            <p class="text-xs text-gray-500 mt-1">{{ $project['technologies'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                @elseif($section->section_type === 'social_links')
                    <div class="flex flex-wrap gap-3">
                        @foreach($content as $link)
                        <span class="text-sm text-gray-700"><strong>{{ $link['platform'] ?? '' }}</strong>: {{ $link['url'] ?? '' }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>

    {{-- Edit Mode --}}
    <div x-show="!showPreview" x-transition>
        {{-- Step 1: Basic Info --}}
        <div x-show="currentStep === 0" class="glass-card p-5 sm:p-8 animate-scale-in">
            <h3 class="text-lg sm:text-xl font-bold mb-2">Basic Information</h3>
            <p class="text-gray-500 dark:text-white/50 text-sm mb-6">This is how people will see you. Add your name, profession, and a short bio.</p>
            <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-5" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Full Name *</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="e.g. Mr. Nas">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Profession *</label>
                    <input type="text" name="profession" value="{{ old('profession', $profile->profession) }}" required class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="e.g. Software Developer, Graphic Designer">
                    <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">Your job title — this appears prominently on your portfolio.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Biography</label>
                    <textarea name="bio" rows="4" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Write 2-3 sentences about yourself, your background, and what you are passionate about...">{{ old('bio', $profile->bio) }}</textarea>
                    <p class="text-xs text-gray-500 dark:text-white/30 mt-1.5">This will be your "About Me" section on your portfolio.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="e.g. +44 7700 900000">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-white/70 mb-2">Location</label>
                        <input type="text" name="location" value="{{ old('location', $profile->location) }}" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="e.g. London, UK">
                    </div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="submitting" :class="submitting ? 'opacity-50 cursor-not-allowed' : ''" class="btn-primary">
                        <span x-show="!submitting">Save & Continue</span>
                        <span x-show="submitting" class="inline-flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            Processing...
                        </span>
                    </button>
                    <button type="button" @click="currentStep = 1" class="px-5 py-3 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition">Skip for Now</button>
                </div>
            </form>
        </div>

        {{-- Step 2: Work Experience --}}
        <div x-show="currentStep === 1" class="glass-card p-5 sm:p-8 animate-scale-in">
            <h3 class="text-lg sm:text-xl font-bold mb-2">Work Experience</h3>
            <p class="text-gray-500 dark:text-white/50 text-sm mb-6">Add your work history. Each entry includes your job title, company, dates, and a brief description.</p>

            <template x-for="(exp, index) in experiences" :key="'exp-' + index">
                <div class="glass rounded-2xl p-4 sm:p-5 mb-3 border border-gray-200 dark:border-white/10">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-medium text-gray-500 dark:text-white/50 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                            <span x-text="exp.title || 'New Experience'"></span>
                        </span>
                        <button type="button" @click="removeExperience(index)" x-show="experiences.length > 1" class="text-red-400 hover:text-red-300 text-sm transition">Remove</button>
                    </div>
                    <form x-on:submit.prevent="submitExperience($el, exp, index)">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <input type="text" x-model="exp.title" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="exp._errors?.title ? 'border-red-500' : ''" placeholder="Job Title (e.g. Senior Developer)">
                                <p x-show="exp._errors?.title" class="text-red-400 text-xs mt-1" x-text="exp._errors.title"></p>
                            </div>
                            <div>
                                <input type="text" x-model="exp.organization" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="exp._errors?.organization ? 'border-red-500' : ''" placeholder="Company Name">
                                <p x-show="exp._errors?.organization" class="text-red-400 text-xs mt-1" x-text="exp._errors.organization"></p>
                            </div>
                            <input type="text" x-model="exp.period" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Period (e.g. 2022 - Present)">
                            <input type="text" x-model="exp.description" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Brief description of your role">
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <button type="submit" class="btn-primary text-sm px-4 py-2" :disabled="saving === index + '-' + experiences.length">
                                <span x-show="saving !== `exp-${index}`">Save</span>
                                <span x-show="saving === `exp-${index}`" class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Saving...
                                </span>
                            </button>
                            <span x-show="exp._saved" class="text-green-400 text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Saved
                            </span>
                        </div>
                    </form>
                </div>
            </template>

            <button @click="addExperience()" class="w-full py-3 rounded-xl border-2 border-dashed border-gray-400 dark:border-white/20 text-gray-600 dark:text-white/50 hover:border-orange-500 hover:text-orange-500 transition text-sm font-medium">+ Add Another Experience</button>

            <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-white/5">
                <button @click="currentStep = 0" class="px-5 py-3 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition">Back</button>
                <button @click="currentStep = 2" class="btn-primary">Continue to Education</button>
            </div>
        </div>

        {{-- Step 3: Education --}}
        <div x-show="currentStep === 2" class="glass-card p-5 sm:p-8 animate-scale-in">
            <h3 class="text-lg sm:text-xl font-bold mb-2">Education</h3>
            <p class="text-gray-500 dark:text-white/50 text-sm mb-6">Add your academic background — degrees, certifications, and courses.</p>

            <template x-for="(edu, index) in education" :key="'edu-' + index">
                <div class="glass rounded-2xl p-4 sm:p-5 mb-3 border border-gray-200 dark:border-white/10">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-medium text-gray-500 dark:text-white/50 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                            <span x-text="edu.title || 'New Education'"></span>
                        </span>
                        <button type="button" @click="removeEducation(index)" x-show="education.length > 1" class="text-red-400 hover:text-red-300 text-sm transition">Remove</button>
                    </div>
                    <form x-on:submit.prevent="submitEducation($el, edu, index)">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <input type="text" x-model="edu.title" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="edu._errors?.title ? 'border-red-500' : ''" placeholder="Degree / Certificate (e.g. BSc Computer Science)">
                                <p x-show="edu._errors?.title" class="text-red-400 text-xs mt-1" x-text="edu._errors.title"></p>
                            </div>
                            <div>
                                <input type="text" x-model="edu.organization" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="edu._errors?.organization ? 'border-red-500' : ''" placeholder="Institution (e.g. University of London)">
                                <p x-show="edu._errors?.organization" class="text-red-400 text-xs mt-1" x-text="edu._errors.organization"></p>
                            </div>
                            <input type="text" x-model="edu.period" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Period (e.g. 2018 - 2022)">
                            <input type="text" x-model="edu.description" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Any additional details">
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <button type="submit" class="btn-primary text-sm px-4 py-2" :disabled="saving === `edu-${index}`">
                                <span x-show="saving !== `edu-${index}`">Save</span>
                                <span x-show="saving === `edu-${index}`" class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Saving...
                                </span>
                            </button>
                            <span x-show="edu._saved" class="text-green-400 text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Saved
                            </span>
                        </div>
                    </form>
                </div>
            </template>

            <button @click="addEducation()" class="w-full py-3 rounded-xl border-2 border-dashed border-gray-400 dark:border-white/20 text-gray-600 dark:text-white/50 hover:border-orange-500 hover:text-orange-500 transition text-sm font-medium">+ Add Another Education</button>

            <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-white/5">
                <button @click="currentStep = 1" class="px-5 py-3 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition">Back</button>
                <button @click="currentStep = 3" class="btn-primary">Continue to Skills</button>
            </div>
        </div>

        {{-- Step 4: Skills --}}
        <div x-show="currentStep === 3" class="glass-card p-5 sm:p-8 animate-scale-in">
            <h3 class="text-lg sm:text-xl font-bold mb-2">Your Skills</h3>
            <p class="text-gray-500 dark:text-white/50 text-sm mb-6">What are you good at? Add your technical and soft skills with proficiency levels.</p>

            <template x-for="(skill, index) in skills" :key="'skill-' + index">
                <div class="glass rounded-2xl p-4 sm:p-5 mb-3 border border-gray-200 dark:border-white/10">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-medium text-gray-500 dark:text-white/50 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                            <span x-text="skill.name || 'New Skill'"></span>
                        </span>
                        <button type="button" @click="removeSkill(index)" x-show="skills.length > 1" class="text-red-400 hover:text-red-300 text-sm transition">Remove</button>
                    </div>
                    <form x-on:submit.prevent="submitSkill($el, skill, index)">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <input type="text" x-model="skill.name" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="skill._errors?.name ? 'border-red-500' : ''" placeholder="Skill Name (e.g. JavaScript, Photoshop)">
                                <p x-show="skill._errors?.name" class="text-red-400 text-xs mt-1" x-text="skill._errors.name"></p>
                            </div>
                            <select x-model="skill.level" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white bg-white dark:bg-gray-800">
                                <option value="Beginner">Beginner</option>
                                <option value="Intermediate">Intermediate</option>
                                <option value="Advanced">Advanced</option>
                                <option value="Expert">Expert</option>
                            </select>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <button type="submit" class="btn-primary text-sm px-4 py-2" :disabled="saving === `skill-${index}`">
                                <span x-show="saving !== `skill-${index}`">Save</span>
                                <span x-show="saving === `skill-${index}`" class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Saving...
                                </span>
                            </button>
                            <span x-show="skill._saved" class="text-green-400 text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Saved
                            </span>
                        </div>
                    </form>
                </div>
            </template>

            <button @click="addSkill()" class="w-full py-3 rounded-xl border-2 border-dashed border-gray-400 dark:border-white/20 text-gray-600 dark:text-white/50 hover:border-orange-500 hover:text-orange-500 transition text-sm font-medium">+ Add Another Skill</button>

            <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-white/5">
                <button @click="currentStep = 2" class="px-5 py-3 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition">Back</button>
                <button @click="currentStep = 4" class="btn-primary">Continue to Projects</button>
            </div>
        </div>

        {{-- Step 5: Projects --}}
        <div x-show="currentStep === 4" class="glass-card p-5 sm:p-8 animate-scale-in">
            <h3 class="text-lg sm:text-xl font-bold mb-2">Your Projects</h3>
            <p class="text-gray-500 dark:text-white/50 text-sm mb-6">Showcase things you have built or created. Include a description and link if available.</p>

            <template x-for="(project, index) in projects" :key="'project-' + index">
                <div class="glass rounded-2xl p-4 sm:p-5 mb-3 border border-gray-200 dark:border-white/10">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-medium text-gray-500 dark:text-white/50 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                            <span x-text="project.title || 'New Project'"></span>
                        </span>
                        <button type="button" @click="removeProject(index)" x-show="projects.length > 1" class="text-red-400 hover:text-red-300 text-sm transition">Remove</button>
                    </div>
                    <form x-on:submit.prevent="submitProject($el, project, index)">
                        <div class="space-y-3">
                            <div>
                                <input type="text" x-model="project.title" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="project._errors?.title ? 'border-red-500' : ''" placeholder="Project Name">
                                <p x-show="project._errors?.title" class="text-red-400 text-xs mt-1" x-text="project._errors.title"></p>
                            </div>
                            <textarea x-model="project.description" rows="2" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Describe what this project does"></textarea>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <input type="url" x-model="project.link" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Project URL (optional)">
                                <input type="text" x-model="project.technologies" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" placeholder="Technologies used (e.g. React, Node.js)">
                            </div>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <button type="submit" class="btn-primary text-sm px-4 py-2" :disabled="saving === `project-${index}`">
                                <span x-show="saving !== `project-${index}`">Save</span>
                                <span x-show="saving === `project-${index}`" class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Saving...
                                </span>
                            </button>
                            <span x-show="project._saved" class="text-green-400 text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Saved
                            </span>
                        </div>
                    </form>
                </div>
            </template>

            <button @click="addProject()" class="w-full py-3 rounded-xl border-2 border-dashed border-gray-400 dark:border-white/20 text-gray-600 dark:text-white/50 hover:border-orange-500 hover:text-orange-500 transition text-sm font-medium">+ Add Another Project</button>

            <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-white/5">
                <button @click="currentStep = 3" class="px-5 py-3 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition">Back</button>
                <button @click="currentStep = 5" class="btn-primary">Continue to Social Links</button>
            </div>
        </div>

        {{-- Step 6: Social Links --}}
        <div x-show="currentStep === 5" class="glass-card p-5 sm:p-8 animate-scale-in">
            <h3 class="text-lg sm:text-xl font-bold mb-2">Social Links</h3>
            <p class="text-gray-500 dark:text-white/50 text-sm mb-6">Add links to your social media profiles so people can connect with you.</p>

            <template x-for="(link, index) in socialLinks" :key="'social-' + index">
                <div class="glass rounded-2xl p-4 sm:p-5 mb-3 border border-gray-200 dark:border-white/10">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-sm font-medium text-gray-500 dark:text-white/50 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-orange-500/10 text-orange-400 flex items-center justify-center text-xs font-bold" x-text="index + 1"></span>
                            <span x-text="link.platform || 'New Link'"></span>
                        </span>
                        <button type="button" @click="removeSocialLink(index)" x-show="socialLinks.length > 1" class="text-red-400 hover:text-red-300 text-sm transition">Remove</button>
                    </div>
                    <form x-on:submit.prevent="submitSocialLink($el, link, index)">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <input type="text" x-model="link.platform" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="link._errors?.platform ? 'border-red-500' : ''" placeholder="Platform (e.g. LinkedIn, GitHub)">
                                <p x-show="link._errors?.platform" class="text-red-400 text-xs mt-1" x-text="link._errors.platform"></p>
                            </div>
                            <div>
                                <input type="url" x-model="link.url" class="w-full px-4 py-3 glass-input text-gray-900 dark:text-white" :class="link._errors?.url ? 'border-red-500' : ''" placeholder="Full Profile URL">
                                <p x-show="link._errors?.url" class="text-red-400 text-xs mt-1" x-text="link._errors.url"></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 mt-3">
                            <button type="submit" class="btn-primary text-sm px-4 py-2" :disabled="saving === `social-${index}`">
                                <span x-show="saving !== `social-${index}`">Save</span>
                                <span x-show="saving === `social-${index}`" class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Saving...
                                </span>
                            </button>
                            <span x-show="link._saved" class="text-green-400 text-sm flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Saved
                            </span>
                        </div>
                    </form>
                </div>
            </template>

            <button @click="addSocialLink()" class="w-full py-3 rounded-xl border-2 border-dashed border-gray-400 dark:border-white/20 text-gray-600 dark:text-white/50 hover:border-orange-500 hover:text-orange-500 transition text-sm font-medium">+ Add Another Link</button>

            <div class="flex gap-3 mt-6 pt-4 border-t border-gray-200 dark:border-white/5">
                <button @click="currentStep = 4" class="px-5 py-3 rounded-xl text-sm font-medium border border-gray-300 dark:border-white/10 text-gray-700 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/5 transition">Back</button>
                <button @click="showPreview = true" class="btn-primary">Preview Your Resume</button>
            </div>
        </div>
    </div>

    {{-- Current Sections Summary --}}
    @if($sections->count() > 0)
    <div class="glass-card p-5 sm:p-8 mt-6 animate-scale-in" x-data="{ open: {{ $sections->count() > 0 ? 'true' : 'false' }} }" x-show="open">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg sm:text-xl font-bold">Current Sections <span class="text-sm font-normal text-gray-500 dark:text-white/40">({{ $sections->count() }} total)</span></h3>
            <button @click="open = !open" class="text-sm text-gray-500 dark:text-white/40 hover:text-orange-400 transition" x-text="open ? 'Collapse' : 'Expand'"></button>
        </div>
        <div x-show="open" x-collapse>
            <div class="space-y-4">
                @foreach($sections as $section)
                @php $content = $section->content; @endphp
                <div class="glass rounded-xl p-4" x-data="{ deleting: false }">
                    <div class="flex justify-between items-center mb-3">
                        <h4 class="font-semibold capitalize flex items-center gap-2">
                            @switch($section->section_type)
                                @case('experience')
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                @break
                                @case('education')
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                @break
                                @case('skills')
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                @break
                                @case('projects')
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                @break
                                @default
                                <svg class="w-4 h-4 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"/></svg>
                            @endswitch
                            {{ str_replace('_', ' ', $section->section_type) }}
                        </h4>
                        <form action="{{ route('user.profile.sections.destroy', $section->id) }}" method="POST" onsubmit="return confirm('Delete this section?')" @submit="deleting = true">
                            @csrf
                            @method('DELETE')
                            <button type="submit" :disabled="deleting" :class="deleting ? 'opacity-50 cursor-not-allowed' : ''" class="text-red-400 hover:text-red-300 text-sm transition">
                                <span x-show="!deleting">Delete</span>
                                <span x-show="deleting" class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                </span>
                            </button>
                        </form>
                    </div>
                    @if(in_array($section->section_type, ['experience', 'education']))
                        <div class="space-y-2">
                            @foreach($content as $item)
                            <div class="flex items-start gap-3 text-sm">
                                <div class="w-1.5 h-1.5 rounded-full bg-orange-500 mt-1.5 flex-shrink-0"></div>
                                <div>
                                    <span class="font-medium text-gray-800 dark:text-white">{{ $item['title'] ?? '' }}</span>
                                    <span class="text-gray-500 dark:text-white/40"> at {{ $item['organization'] ?? '' }}</span>
                                    @if(isset($item['period']))
                                    <span class="text-xs text-gray-400 dark:text-white/30 ml-2">{{ $item['period'] }}</span>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @elseif($section->section_type === 'skills')
                        <div class="flex flex-wrap gap-2">
                            @foreach($content as $skill)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-orange-500/10 text-orange-400 border border-orange-500/20">
                                {{ is_array($skill) ? ($skill['name'] ?? '') : $skill }}
                                @if(is_array($skill) && !empty($skill['level']))
                                <span class="opacity-60">· {{ $skill['level'] }}</span>
                                @endif
                            </span>
                            @endforeach
                        </div>
                    @elseif($section->section_type === 'projects')
                        <div class="space-y-2">
                            @foreach($content as $project)
                            <div class="text-sm">
                                <span class="font-medium text-gray-800 dark:text-white">{{ $project['title'] ?? '' }}</span>
                                @if(isset($project['technologies']))
                                <span class="text-xs text-gray-400 dark:text-white/30 ml-2">{{ $project['technologies'] }}</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    @elseif($section->section_type === 'social_links')
                        <div class="flex flex-wrap gap-2">
                            @foreach($content as $link)
                            <span class="text-sm text-gray-600 dark:text-white/60"><strong>{{ $link['platform'] ?? '' }}</strong></span>
                            @endforeach
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce }}">
function profileWizard() {
    return {
        currentStep: 0,
        showPreview: false,
        saving: false,
        toast: { show: false, type: 'success', message: '' },

        tabs: [
            { key: 'basic', label: 'Basic Info', completed: {{ $profile->profession ? 'true' : 'false' }}, hasErrors: false },
            { key: 'experience', label: 'Experience', completed: {{ $sections->where('section_type', 'experience')->count() > 0 ? 'true' : 'false' }}, hasErrors: false },
            { key: 'education', label: 'Education', completed: {{ $sections->where('section_type', 'education')->count() > 0 ? 'true' : 'false' }}, hasErrors: false },
            { key: 'skills', label: 'Skills', completed: {{ $sections->where('section_type', 'skills')->count() > 0 ? 'true' : 'false' }}, hasErrors: false },
            { key: 'projects', label: 'Projects', completed: {{ $sections->where('section_type', 'projects')->count() > 0 ? 'true' : 'false' }}, hasErrors: false },
            { key: 'social', label: 'Social', completed: {{ $sections->where('section_type', 'social_links')->count() > 0 ? 'true' : 'false' }}, hasErrors: false },
        ],

        @php
            $mapSection = function($type, $default) use ($existingData) {
                $items = $existingData[$type] ?? collect();
                if ($items->isEmpty()) {
                    return json_encode([$default]);
                }
                return $items->toJson();
            };
        @endphp

        experiences: {!! $mapSection('experience', ['section_id' => null, 'title' => '', 'organization' => '', 'period' => '', 'description' => '']) !!},
        education: {!! $mapSection('education', ['section_id' => null, 'title' => '', 'organization' => '', 'period' => '', 'description' => '']) !!},
        skills: {!! $mapSection('skills', ['section_id' => null, 'name' => '', 'level' => 'Intermediate']) !!},
        projects: {!! $mapSection('projects', ['section_id' => null, 'title' => '', 'description' => '', 'link' => '', 'technologies' => '']) !!},
        socialLinks: {!! $mapSection('social_links', ['section_id' => null, 'platform' => '', 'url' => '']) !!},

        get csrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        },

        showToast(type, message) {
            this.toast = { show: true, type, message };
            setTimeout(() => { this.toast.show = false; }, 2500);
        },

        validate(fields, item) {
            let valid = true;
            if (!item._errors) item._errors = {};
            for (const key of fields) {
                if (!item[key] || !item[key].trim()) {
                    item._errors[key] = key.charAt(0).toUpperCase() + key.slice(1).replace('_', ' ') + ' is required';
                    valid = false;
                } else {
                    delete item._errors[key];
                }
            }
            return valid;
        },

        clearErrors(item) {
            if (item._errors) item._errors = {};
        },

        async saveSection(sectionType, item, index) {
            this.clearErrors(item);

            const required = {
                experience: ['title', 'organization'],
                education: ['title', 'organization'],
                skills: ['name'],
                projects: ['title'],
                social_links: ['platform', 'url'],
            };

            if (!this.validate(required[sectionType] || [], item)) {
                this.showToast('error', 'Please fill in all required fields.');
                return;
            }

            const savingKey = sectionType === 'experience' ? 'exp' : (sectionType === 'education' ? 'edu' : sectionType === 'skills' ? 'skill' : sectionType === 'projects' ? 'project' : 'social');
            this.saving = `${savingKey}-${index}`;

            const payload = { ...item };
            delete payload._errors;
            delete payload._saved;

            try {
                const formData = new FormData();
                formData.append('_token', this.csrfToken);
                formData.append('section_type', sectionType);
                formData.append('content', JSON.stringify([payload]));
                if (item.section_id) {
                    formData.append('section_id', item.section_id);
                }

                const response = await fetch('{{ route('user.profile.sections.store') }}', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error || 'Failed to save');
                }

                item.section_id = data.section.id;
                item._saved = true;

                const tabKey = {
                    'experience': 'experience',
                    'education': 'education',
                    'skills': 'skills',
                    'projects': 'projects',
                    'social_links': 'social',
                } [sectionType];

                const tab = this.tabs.find(t => t.key === tabKey);
                if (tab) tab.completed = true;

                this.showToast('success', 'Saved successfully!');

                setTimeout(() => { item._saved = false; }, 2000);

            } catch (err) {
                this.showToast('error', err.message || 'Could not save');
            } finally {
                this.saving = false;
            }
        },

        markTabCompleted(sectionType) {
            const tabMap = {
                'experience': 'experience',
                'education': 'education',
                'skills': 'skills',
                'projects': 'projects',
                'social_links': 'social',
            };
            const tabKey = tabMap[sectionType];
            if (!tabKey) return;
            const tab = this.tabs.find(t => t.key === tabKey);
            if (tab) tab.completed = true;
        },

        addExperience() {
            this.experiences.push({ section_id: null, title: '', organization: '', period: '', description: '' });
        },
        removeExperience(i) { this.experiences.splice(i, 1); },
        submitExperience(form, exp, index) { this.saveSection('experience', exp, index); },

        addEducation() {
            this.education.push({ section_id: null, title: '', organization: '', period: '', description: '' });
        },
        removeEducation(i) { this.education.splice(i, 1); },
        submitEducation(form, edu, index) { this.saveSection('education', edu, index); },

        addSkill() { this.skills.push({ section_id: null, name: '', level: 'Intermediate' }); },
        removeSkill(i) { this.skills.splice(i, 1); },
        submitSkill(form, skill, index) { this.saveSection('skills', skill, index); },

        addProject() { this.projects.push({ section_id: null, title: '', description: '', link: '', technologies: '' }); },
        removeProject(i) { this.projects.splice(i, 1); },
        submitProject(form, project, index) { this.saveSection('projects', project, index); },

        addSocialLink() { this.socialLinks.push({ section_id: null, platform: '', url: '' }); },
        removeSocialLink(i) { this.socialLinks.splice(i, 1); },
        submitSocialLink(form, link, index) { this.saveSection('social_links', link, index); },
    };
}
</script>
@endpush
