@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-md border border-slate-200 max-w-2xl mx-auto">
    <a href="{{ route('clientes.index') }}" 
       class="text-blue-600 hover:text-blue-700 transition-all duration-300 inline-flex items-center gap-2 font-medium hover:gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
        </svg>
        Volver a Clientes
    </a>
    <h1 class="text-3xl font-bold text-slate-800 mt-4">Editar Cliente</h1>
    <p class="text-slate-600 mt-2">Complete la información del cliente para actualizar sus datos</p>

    {{-- Mostrar errores --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Nombre (solo letras) --}}
        <div>
            <label class="block text-sm font-medium text-slate-700">Nombre</label>
            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre', $cliente->nombre) }}"
                   maxlength="50"
                   pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
                   title="Solo se permiten letras y espacios"
                   required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none">
            <span id="nombre-error" class="text-red-500 text-sm hidden">Solo se permiten letras y espacios</span>
        </div>

        {{-- Teléfono --}}
        <div>
            <label class="block text-sm font-medium text-slate-700">Teléfono</label>
            <div class="flex gap-2">
                <select id="country_code" 
                        class="w-32 mt-1 px-2 py-2 border border-slate-300 rounded-lg focus:ring focus:ring-blue-300 outline-none">
                    <option value="+93">🇦🇫 +93 Afganistán</option>
                    <option value="+355">🇦🇱 +355 Albania</option>
                    <option value="+49">🇩🇪 +49 Alemania</option>
                    <option value="+376">🇦🇩 +376 Andorra</option>
                    <option value="+244">🇦🇴 +244 Angola</option>
                    <option value="+54">🇦🇷 +54 Argentina</option>
                    <option value="+374">🇦🇲 +374 Armenia</option>
                    <option value="+61">🇦🇺 +61 Australia</option>
                    <option value="+43">🇦🇹 +43 Austria</option>
                    <option value="+994">🇦🇿 +994 Azerbaiyán</option>
                    <option value="+973">🇧🇭 +973 Baréin</option>
                    <option value="+880">🇧🇩 +880 Bangladés</option>
                    <option value="+32">🇧🇪 +32 Bélgica</option>
                    <option value="+501">🇧🇿 +501 Belice</option>
                    <option value="+229">🇧🇯 +229 Benín</option>
                    <option value="+591">🇧🇴 +591 Bolivia</option>
                    <option value="+387">🇧🇦 +387 Bosnia</option>
                    <option value="+267">🇧🇼 +267 Botsuana</option>
                    <option value="+55">🇧🇷 +55 Brasil</option>
                    <option value="+359">🇧🇬 +359 Bulgaria</option>
                    <option value="+226">🇧🇫 +226 Burkina Faso</option>
                    <option value="+257">🇧🇮 +257 Burundi</option>
                    <option value="+855">🇰🇭 +855 Camboya</option>
                    <option value="+237">🇨🇲 +237 Camerún</option>
                    <option value="+1">🇨🇦 +1 Canadá</option>
                    <option value="+56">🇨🇱 +56 Chile</option>
                    <option value="+86">🇨🇳 +86 China</option>
                    <option value="+57">🇨🇴 +57 Colombia</option>
                    <option value="+506">🇨🇷 +506 Costa Rica</option>
                    <option value="+385">🇭🇷 +385 Croacia</option>
                    <option value="+53">🇨🇺 +53 Cuba</option>
                    <option value="+45">🇩🇰 +45 Dinamarca</option>
                    <option value="+593">🇪🇨 +593 Ecuador</option>
                    <option value="+20">🇪🇬 +20 Egipto</option>
                    <option value="+503">🇸🇻 +503 El Salvador</option>
                    <option value="+971">🇦🇪 +971 Emiratos</option>
                    <option value="+421">🇸🇰 +421 Eslovaquia</option>
                    <option value="+386">🇸🇮 +386 Eslovenia</option>
                    <option value="+34">🇪🇸 +34 España</option>
                    <option value="+1">🇺🇸 +1 Estados Unidos</option>
                    <option value="+372">🇪🇪 +372 Estonia</option>
                    <option value="+251">🇪🇹 +251 Etiopía</option>
                    <option value="+63">🇵🇭 +63 Filipinas</option>
                    <option value="+358">🇫🇮 +358 Finlandia</option>
                    <option value="+33">🇫🇷 +33 Francia</option>
                    <option value="+995">🇬🇪 +995 Georgia</option>
                    <option value="+233">🇬🇭 +233 Ghana</option>
                    <option value="+30">🇬🇷 +30 Grecia</option>
                    <option value="+502">🇬🇹 +502 Guatemala</option>
                    <option value="+224">🇬🇳 +224 Guinea</option>
                    <option value="+509">🇭🇹 +509 Haití</option>
                    <option value="+504">🇭🇳 +504 Honduras</option>
                    <option value="+852">🇭🇰 +852 Hong Kong</option>
                    <option value="+36">🇭🇺 +36 Hungría</option>
                    <option value="+91">🇮🇳 +91 India</option>
                    <option value="+62">🇮🇩 +62 Indonesia</option>
                    <option value="+98">🇮🇷 +98 Irán</option>
                    <option value="+964">🇮🇶 +964 Irak</option>
                    <option value="+353">🇮🇪 +353 Irlanda</option>
                    <option value="+354">🇮🇸 +354 Islandia</option>
                    <option value="+972">🇮🇱 +972 Israel</option>
                    <option value="+39">🇮🇹 +39 Italia</option>
                    <option value="+81">🇯🇵 +81 Japón</option>
                    <option value="+962">🇯🇴 +962 Jordania</option>
                    <option value="+7">🇰🇿 +7 Kazajistán</option>
                    <option value="+254">🇰🇪 +254 Kenia</option>
                    <option value="+965">🇰🇼 +965 Kuwait</option>
                    <option value="+371">🇱🇻 +371 Letonia</option>
                    <option value="+961">🇱🇧 +961 Líbano</option>
                    <option value="+231">🇱🇷 +231 Liberia</option>
                    <option value="+218">🇱🇾 +218 Libia</option>
                    <option value="+370">🇱🇹 +370 Lituania</option>
                    <option value="+352">🇱🇺 +352 Luxemburgo</option>
                    <option value="+389">🇲🇰 +389 Macedonia</option>
                    <option value="+261">🇲🇬 +261 Madagascar</option>
                    <option value="+60">🇲🇾 +60 Malasia</option>
                    <option value="+223">🇲🇱 +223 Malí</option>
                    <option value="+356">🇲🇹 +356 Malta</option>
                    <option value="+212">🇲🇦 +212 Marruecos</option>
                    <option value="+52">🇲🇽 +52 México</option>
                    <option value="+373">🇲🇩 +373 Moldavia</option>
                    <option value="+377">🇲🇨 +377 Mónaco</option>
                    <option value="+976">🇲🇳 +976 Mongolia</option>
                    <option value="+258">🇲🇿 +258 Mozambique</option>
                    <option value="+95">🇲🇲 +95 Myanmar</option>
                    <option value="+264">🇳🇦 +264 Namibia</option>
                    <option value="+977">🇳🇵 +977 Nepal</option>
                    <option value="+505">🇳🇮 +505 Nicaragua</option>
                    <option value="+227">🇳🇪 +227 Níger</option>
                    <option value="+234">🇳🇬 +234 Nigeria</option>
                    <option value="+47">🇳🇴 +47 Noruega</option>
                    <option value="+64">🇳🇿 +64 Nueva Zelanda</option>
                    <option value="+31">🇳🇱 +31 Países Bajos</option>
                    <option value="+92">🇵🇰 +92 Pakistán</option>
                    <option value="+507">🇵🇦 +507 Panamá</option>
                    <option value="+595">🇵🇾 +595 Paraguay</option>
                    <option value="+51">🇵🇪 +51 Perú</option>
                    <option value="+48">🇵🇱 +48 Polonia</option>
                    <option value="+351">🇵🇹 +351 Portugal</option>
                    <option value="+974">🇶🇦 +974 Catar</option>
                    <option value="+44">🇬🇧 +44 Reino Unido</option>
                    <option value="+236">🇨🇫 +236 Rep. Centroafricana</option>
                    <option value="+420">🇨🇿 +420 Rep. Checa</option>
                    <option value="+243">🇨🇩 +243 Rep. del Congo</option>
                    <option value="+1">🇩🇴 +1 Rep. Dominicana</option>
                    <option value="+40">🇷🇴 +40 Rumania</option>
                    <option value="+7">🇷🇺 +7 Rusia</option>
                    <option value="+966">🇸🇦 +966 Arabia Saudita</option>
                    <option value="+221">🇸🇳 +221 Senegal</option>
                    <option value="+381">🇷🇸 +381 Serbia</option>
                    <option value="+65">🇸🇬 +65 Singapur</option>
                    <option value="+963">🇸🇾 +963 Siria</option>
                    <option value="+27">🇿🇦 +27 Sudáfrica</option>
                    <option value="+82">🇰🇷 +82 Corea del Sur</option>
                    <option value="+94">🇱🇰 +94 Sri Lanka</option>
                    <option value="+46">🇸🇪 +46 Suecia</option>
                    <option value="+41">🇨🇭 +41 Suiza</option>
                    <option value="+66">🇹🇭 +66 Tailandia</option>
                    <option value="+886">🇹🇼 +886 Taiwán</option>
                    <option value="+255">🇹🇿 +255 Tanzania</option>
                    <option value="+216">🇹🇳 +216 Túnez</option>
                    <option value="+90">🇹🇷 +90 Turquía</option>
                    <option value="+380">🇺🇦 +380 Ucrania</option>
                    <option value="+256">🇺🇬 +256 Uganda</option>
                    <option value="+598">🇺🇾 +598 Uruguay</option>
                    <option value="+998">🇺🇿 +998 Uzbekistán</option>
                    <option value="+58">🇻🇪 +58 Venezuela</option>
                    <option value="+84">🇻🇳 +84 Vietnam</option>
                    <option value="+967">🇾🇪 +967 Yemen</option>
                    <option value="+260">🇿🇲 +260 Zambia</option>
                    <option value="+263">🇿🇼 +263 Zimbabue</option>
                </select>
                <input type="text"
                       id="phone_number"
                       class="flex-1 mt-1 border border-slate-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none"
                       placeholder="300 123 4567"
                       maxlength="15"
                       oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            </div>
            <input type="hidden" name="telefono" id="telefono" value="{{ old('telefono', $cliente->telefono) }}">
            <span id="telefono-error" class="text-red-500 text-sm hidden">Solo se permiten números</span>
        </div>

        {{-- Email (obligatorio y debe terminar en .com) --}}
        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email', $cliente->email) }}"
                   pattern="^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.(com)$"
                   title="El correo debe terminar en .com"
                   maxlength="50"
                   required
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none">
            <span id="email-error" class="text-red-500 text-sm hidden">El correo debe terminar en .com</span>
        </div>

        {{-- Dirección --}}
        <div>
            <label class="block text-sm font-medium text-slate-700">Dirección</label>
            <input type="text"
                   name="direccion"
                   value="{{ old('direccion', $cliente->direccion) }}"
                   required
                   maxlength="50"
                   class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none">
        </div>

        {{-- Estado --}}
        <div>
            <label class="block text-sm font-medium text-slate-700">Estado</label>
            <select name="estado"
                class="mt-1 w-full border border-slate-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300 outline-none">
                <option value="activo" {{ $cliente->estado === 'activo' ? 'selected' : '' }}>Activo</option>
                <option value="moroso" {{ $cliente->estado === 'moroso' ? 'selected' : '' }}>Moroso</option>
            </select>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('clientes.index') }}"
                class="px-4 py-2 bg-slate-600 hover:bg-slate-700 text-white rounded-lg transition">
                Cancelar
            </a>

            <button type="submit"
                id="submit-btn"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                Guardar Cambios
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Parsear teléfono existente
    const fullPhone = '{{ old("telefono", $cliente->telefono) }}';
    const countryCodeSelect = document.getElementById('country_code');
    const phoneNumberInput = document.getElementById('phone_number');
    const hiddenTelefono = document.getElementById('telefono');
    
    if (fullPhone) {
        // Intentar extraer código de país
        const match = fullPhone.match(/^(\+\d+)\s*(.*)$/);
        if (match) {
            const code = match[1];
            const number = match[2].trim();
            
            // Seleccionar código de país si existe en el select
            const option = Array.from(countryCodeSelect.options).find(opt => opt.value === code);
            if (option) {
                countryCodeSelect.value = code;
            }
            phoneNumberInput.value = number;
        } else {
            // Si no tiene formato de código, poner todo en el número
            phoneNumberInput.value = fullPhone.replace(/[^0-9]/g, '');
        }
    }
    
    // Función para actualizar teléfono oculto
    const updatePhone = () => {
        const code = countryCodeSelect.value;
        const number = phoneNumberInput.value.trim();
        hiddenTelefono.value = code + ' ' + number;
    };
    
    // Actualizar en tiempo real
    countryCodeSelect.addEventListener('change', updatePhone);
    phoneNumberInput.addEventListener('input', updatePhone);
    
    // Validación para Nombre (solo letras y espacios)
    const nombreInput = document.getElementById('nombre');
    const nombreError = document.getElementById('nombre-error');
    
    nombreInput.addEventListener('input', function(e) {
        // Eliminar cualquier caracter que no sea letra o espacio
        this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '');
        
        if (this.value !== e.target.value) {
            nombreError.classList.remove('hidden');
        } else {
            nombreError.classList.add('hidden');
        }
    });


    // Validación para Email (debe terminar en .com)
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('email-error');
    const submitBtn = document.getElementById('submit-btn');
    
    function validarEmail() {
        const regex = /^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.com$/;
        
        if (emailInput.value && !regex.test(emailInput.value)) {
            emailError.classList.remove('hidden');
            emailInput.classList.add('border-red-500');
            return false;
        } else {
            emailError.classList.add('hidden');
            emailInput.classList.remove('border-red-500');
            return true;
        }
    }
    
    emailInput.addEventListener('blur', validarEmail);
    emailInput.addEventListener('input', validarEmail);

    // Validar antes de enviar el formulario
    document.querySelector('form').addEventListener('submit', function(e) {
        if (!validarEmail()) {
            e.preventDefault();
            emailInput.focus();
            alert('Por favor, ingrese un correo válido que termine en .com');
        }
    });
});
</script>
@endsection