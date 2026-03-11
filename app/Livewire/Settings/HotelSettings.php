<?php

namespace App\Livewire\Settings;

use App\Models\HotelSetting;
use Livewire\Component;

class HotelSettings extends Component
{
    public array $settings = [];
    public string $activeTab = 'general';

    public function mount(): void
    {
        $this->settings = HotelSetting::pluck('value', 'key')->toArray();
    }

    public function save(): void
    {
        foreach ($this->settings as $key => $value) {
            HotelSetting::set($key, $value);
        }
        $this->dispatch('success', 'Paramètres enregistrés avec succès');
    }

    public function render()
    {
        return view('livewire.settings.hotel-settings');
    }
}
