@extends('layouts.app')

@section('title', 'Panel de Empleado')

@section('content')
<div class="max-w-7xl mx-auto">
    
    {{-- Encabezado --}}
    <div class="mb-8 opacity-0 animate-[fadeInDown_0.6s_ease-out_forwards]">
        <h1 class="text-3xl font-bold text-slate-800">Panel de Empleado</h1>
        <p class="text-slate-600 mt-2">Bienvenido, {{ auth()->user()->name }}</p>
    </div>

    {{-- Acciones Rápidas - 4 Módulos Consolidados --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        {{-- Módulo Ventas (Consolidado: Nueva Venta + Mis Ventas + Generar Factura) --}}
        <a href="{{ route('ventas.index') }}" 
           class="bg-gradient-to-br from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white p-6 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl opacity-0 animate-[fadeInUp_0.6s_ease-out_0.2s_forwards] group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Ventas</h3>
            <p class="text-blue-100 text-sm">Crear ventas, generar facturas y ver historial</p>
        </a>

        {{-- Ver Productos --}}
        <a href="{{ route('productos.index') }}" 
           class="bg-gradient-to-br from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white p-6 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl opacity-0 animate-[fadeInUp_0.6s_ease-out_0.3s_forwards] group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Ver Productos</h3>
            <p class="text-green-100 text-sm">Consultar catálogo, precios y stock</p>
        </a>

        {{-- Buscar Clientes --}}
        <a href="{{ route('clientes.index') }}" 
           class="bg-gradient-to-br from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white p-6 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl opacity-0 animate-[fadeInUp_0.6s_ease-out_0.4s_forwards] group">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Buscar Clientes</h3>
            <p class="text-orange-100 text-sm">Consultar información de clientes</p>
        </a>

        {{-- Ayuda --}}
        <button onclick="mostrarAyuda()" 
           class="bg-gradient-to-br from-slate-500 to-slate-600 hover:from-slate-600 hover:to-slate-700 text-white p-6 rounded-xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl opacity-0 animate-[fadeInUp_0.6s_ease-out_0.5s_forwards] group text-left">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold mb-2">Ayuda</h3>
            <p class="text-slate-100 text-sm">Guía de uso y soporte</p>
        </button>
    </div>

    {{-- Estadísticas del día --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 mb-8 opacity-0 animate-[fadeInUp_0.6s_ease-out_0.6s_forwards]">
        <h2 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-2">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Mis Estadísticas de Hoy
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Ventas del día --}}
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-blue-500 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-blue-600 font-semibold uppercase">Ventas Hoy</p>
                        <p class="text-2xl font-bold text-blue-800">
                            {{ \App\Models\Venta::where('user_id', auth()->id())->whereDate('created_at', today())->count() }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Total vendido --}}
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-green-500 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-green-600 font-semibold uppercase">Total Vendido</p>
                        <p class="text-2xl font-bold text-green-800">
                            ${{ number_format(\App\Models\Venta::where('user_id', auth()->id())->whereDate('created_at', today())->sum('total'), 2) }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Última venta --}}
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                <div class="flex items-center gap-3 mb-2">
                    <div class="bg-purple-500 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-purple-600 font-semibold uppercase">Última Venta</p>
                        <p class="text-lg font-bold text-purple-800">
                            @php
                                $ultimaVenta = \App\Models\Venta::where('user_id', auth()->id())->latest()->first();
                            @endphp
                            @if($ultimaVenta)
                                {{ $ultimaVenta->created_at->diffForHumans() }}
                            @else
                                Sin ventas aún
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Información importante --}}
    <div class="bg-amber-50 border border-amber-200 rounded-lg p-6 opacity-0 animate-[fadeInUp_0.6s_ease-out_0.8s_forwards]">
        <div class="flex items-start gap-3">
            <svg class="w-6 h-6 text-amber-600 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <div>
                <h3 class="font-bold text-amber-800 mb-2">Información Importante</h3>
                <ul class="text-sm text-amber-700 space-y-1">
                    <li>✓ Puedes crear ventas y generar facturas</li>
                    <li>✓ Consulta productos, precios y stock disponible</li>
                    <li>✓ Busca clientes para asociar a las ventas</li>
                    <li>✗ No puedes editar productos ni precios</li>
                    <li>✗ No puedes eliminar ventas antiguas</li>
                    <li>⚠️ Si tienes dudas, consulta con el administrador</li>
                </ul>
            </div>
        </div>
    </div>

</div>

{{-- Modal de Ayuda --}}
<div id="modalAyuda" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto animate-[scaleIn_0.3s_ease-out]">
        {{-- Header del Modal --}}
        <div class="bg-gradient-to-r from-slate-600 to-slate-700 text-white p-6 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="bg-white bg-opacity-20 p-3 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">Guía Rápida</h2>
                        <p class="text-slate-200 text-sm">Panel de Empleado</p>
                    </div>
                </div>
                <button onclick="cerrarAyuda()" class="text-white hover:bg-white hover:bg-opacity-20 rounded-lg p-2 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Contenido del Modal --}}
        <div class="p-6 space-y-6">
            {{-- Sección: Módulo Ventas --}}
            <div class="border-l-4 border-blue-500 pl-4">
                <h3 class="font-bold text-lg text-slate-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Módulo de Ventas
                </h3>
                <p class="text-slate-600 text-sm mb-2">Desde aquí puedes:</p>
                <ul class="text-sm text-slate-600 space-y-1 ml-4">
                    <li>• Crear nuevas ventas seleccionando productos</li>
                    <li>• Generar facturas automáticamente</li>
                    <li>• Ver tu historial completo de ventas</li>
                    <li>• Consultar detalles de ventas anteriores</li>
                </ul>
            </div>

            {{-- Sección: Ver Productos --}}
            <div class="border-l-4 border-green-500 pl-4">
                <h3 class="font-bold text-lg text-slate-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    Ver Productos
                </h3>
                <p class="text-slate-600 text-sm mb-2">Consulta el catálogo completo:</p>
                <ul class="text-sm text-slate-600 space-y-1 ml-4">
                    <li>• Precios actualizados de todos los productos</li>
                    <li>• Stock disponible en tiempo real</li>
                    <li>• Información detallada de cada producto</li>
                    <li>• Buscar productos por nombre o categoría</li>
                </ul>
            </div>

            {{-- Sección: Buscar Clientes --}}
            <div class="border-l-4 border-orange-500 pl-4">
                <h3 class="font-bold text-lg text-slate-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Buscar Clientes
                </h3>
                <p class="text-slate-600 text-sm mb-2">Accede a la información de clientes:</p>
                <ul class="text-sm text-slate-600 space-y-1 ml-4">
                    <li>• Buscar clientes por nombre o documento</li>
                    <li>• Ver datos de contacto completos</li>
                    <li>• Consultar historial de compras</li>
                    <li>• Asociar clientes a nuevas ventas</li>
                </ul>
            </div>

            {{-- Información importante --}}
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4">
                <h3 class="font-bold text-amber-800 mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Recuerda
                </h3>
                <ul class="text-sm text-amber-700 space-y-1">
                    <li>⚠️ No puedes modificar precios de productos</li>
                    <li>⚠️ No puedes eliminar ventas ya realizadas</li>
                    <li>⚠️ Verifica siempre el stock antes de vender</li>
                    <li>⚠️ Las facturas se generan automáticamente</li>
                </ul>
            </div>

            {{-- Botón de Contactar Soporte --}}
            <div class="pt-4 border-t border-slate-200">
                <p class="text-sm text-slate-600 mb-3">¿Necesitas más ayuda?</p>
                <a href="https://wa.me/qr/XFWN5EY5MAY5M1" 
                   target="_blank"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Contactar Soporte
                </a>
            </div>
        </div>

        {{-- Footer del Modal --}}
        <div class="bg-slate-50 p-4 rounded-b-2xl flex justify-end">
            <button onclick="cerrarAyuda()" 
                    class="bg-slate-600 hover:bg-slate-700 text-white px-6 py-2 rounded-lg font-semibold transition-colors">
                Cerrar
            </button>
        </div>
    </div>
</div>

<style>
@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scaleIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
</style>

<script>
function mostrarAyuda() {
    document.getElementById('modalAyuda').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function cerrarAyuda() {
    document.getElementById('modalAyuda').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Cerrar modal al hacer clic fuera
document.getElementById('modalAyuda').addEventListener('click', function(e) {
    if (e.target === this) {
        cerrarAyuda();
    }
});

// Cerrar modal con tecla ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarAyuda();
    }
});
</script>
@endsection