@props(['global'=>false])
<button
     class="bg-indigo-500 ui button transition blue mini hover:bg-indigo-600 text-white px-3 py-1 rounded text-xs"
     :class="{ 'opacity-50 pointer-events-none': sending }">
     <span x-show="!sending">Send Mail</span>
     <span x-show="sending" class="inline-block animate-pulse">Sending...</span>
 </button>
