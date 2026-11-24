@props(['vehicle'])

@php
    $model = $vehicle->vehicleModel;
    $glb = $model?->asset_glb ? asset($model->asset_glb) : null;
    $image = $model?->asset_image ? asset($model->asset_image) : null;
    $hasVisual = $glb || $image;

    // Initial color factor for 3D GLB based on color_key
    $colorKey = strtolower($vehicle->color_key ?? 'hitam');
    $initialColorFactor = match ($colorKey) {
        'putih', 'white' => [0.94, 0.94, 0.95, 1.0],
        'merah', 'red' => [0.85, 0.15, 0.15, 1.0],
        'biru', 'blue' => [0.15, 0.38, 0.92, 1.0],
        'silver', 'abu-abu', 'gray', 'grey' => [0.72, 0.75, 0.80, 1.0],
        default => [0.08, 0.10, 0.14, 1.0], // hitam / default
    };
@endphp

@if ($hasVisual)
<div class="vehicle-visual-container position-relative d-flex flex-column align-items-center justify-content-center w-100">
    @if ($glb)
        {{-- Layer A: True 3D with <model-viewer> --}}
        <model-viewer
            id="modelViewer-{{ $vehicle->id }}"
            src="{{ $glb }}"
            alt="{{ $vehicle->name }}"
            auto-rotate
            rotation-per-second="15deg"
            camera-controls
            shadow-intensity="1.5"
            shadow-softness="1"
            loading="lazy"
            class="vehicle-model-viewer"
        >
        </model-viewer>

        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const viewer = document.getElementById('modelViewer-{{ $vehicle->id }}');
                if (viewer) {
                    viewer.addEventListener('load', function() {
                        const defaultColor = @json($initialColorFactor);
                        const targetColor = window.selectedColorFactor || defaultColor;
                        const material = viewer.model.materials.find(m => m.name.toLowerCase().includes('body') || m.name.toLowerCase().includes('paint')) || viewer.model.materials[0];
                        if (material && material.pbrMetallicRoughness) {
                            material.pbrMetallicRoughness.setBaseColorFactor(targetColor);
                        }
                    });
                }
            });
        </script>
        @endpush
    @elseif ($image)
        {{-- Layer B: Transparent Studio Image --}}
        <div class="vehicle-image-wrapper position-relative text-center w-100 py-2">
            <img 
                src="{{ $image }}" 
                alt="{{ $vehicle->name }}"
                class="img-fluid vehicle-studio-img"
            >
            <div class="vehicle-ground-shadow"></div>
        </div>
    @endif
</div>
@endif
