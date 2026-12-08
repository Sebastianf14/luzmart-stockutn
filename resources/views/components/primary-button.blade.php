<button {{ $attributes->merge(['type' => 'submit', 'style' => 'background-color: #0B8F2D; color: #FFFFFF;', 'class' => 'inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs uppercase tracking-widest hover:opacity-90 focus:outline-none transition ease-in-out duration-150 cursor-pointer']) }}>
    {{ $slot }}
</button>
