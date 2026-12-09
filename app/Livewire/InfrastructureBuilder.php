<?php
namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Locked;

class InfrastructureBuilder extends Component
{
    #[Locked]
    public string $selected = 'web';

    public function configurations(): array
    {
        return [

            'web' => [
                'name' => 'Web Application',
                'icon' => 'monitor',
                'cpu' => 4,
                'ram' => 8,
                'storage' => 100,
                'instances' => 3,
                'built_with' => ['Virtual Private Servers', 'Load Balancers'],
                'summary' => 'Identical app servers behind a load balancer, sharing one data volume.',
            ],

            'database' => [
                'name' => 'Database',
                'icon' => 'database',
                'cpu' => 4,
                'ram' => 16,
                'storage' => 200,
                'instances' => 1,
                'built_with' => ['Virtual Private Servers', 'Block storage'],
                'summary' => 'One memory-heavy server with a large attached volume, behind a cloud firewall.',
            ],

            'development' => [
                'name' => 'Development Environment',
                'icon' => 'code-xml',
                'cpu' => 2,
                'ram' => 4,
                'storage' => 80,
                'instances' => 1,
                'built_with' => ['Virtual Private Servers'],
                'summary' => 'A single small server you can rebuild, snapshot and resize freely.',
            ],

            'streaming' => [
                'name' => 'Media & Streaming',
                'icon' => 'play',
                'cpu' => 8,
                'ram' => 16,
                'storage' => 320,
                'instances' => 3,
                'built_with' => ['Public Cloud', 'Load Balancers', 'Object storage'],
                'summary' => 'Encoding and delivery nodes behind a load balancer, with media in object storage.',
            ],

            'traffic' => [
                'name' => 'High-Traffic Applications',
                'icon' => 'activity',
                'cpu' => 8,
                'ram' => 16,
                'storage' => 160,
                'instances' => 4,
                'built_with' => ['Public Cloud', 'Load Balancers'],
                'summary' => 'Four large instances share the load, with health checks taking failed nodes out.',
            ],

        ];
    }

    public function selectWorkload(string $workload): void
    {
        if (array_key_exists(
            $workload,
            $this->configurations()
        )) {
            $this->selected = $workload;
        }
    }

    public function render()
    {
        $configurations = $this->configurations();

        return view('livewire.infrastructure-builder', [

            'workloads' => $configurations,

            'configuration' => $configurations[$this->selected],

        ]);
    }
}
