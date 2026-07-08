<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use App\Models\ReceivedPrescription;
use App\Models\ReceivedPrescriptionItem;

class ConsumePrescriptions extends Command
{
    protected $signature = 'rabbitmq:consume-prescriptions';
    protected $description = 'Consume prescriptions from RabbitMQ queue';

    public function handle()
    {
        $this->info('Starting RabbitMQ consumer for prescriptions...');
        
        try {
            $connection = new AMQPStreamConnection(
                env('RABBITMQ_HOST', 'cougar.rmq.cloudamqp.com'),
                env('RABBITMQ_PORT', 5672),
                env('RABBITMQ_USER', 'efiuducx'),
                env('RABBITMQ_PASSWORD', 'qXoY9_gpoAtSS0VTc7yAJKqc5ZRjtbJU'),
                env('RABBITMQ_VHOST', 'efiuducx')
            );
            $channel = $connection->channel();
            
            $channel->queue_declare('prescription_queue', false, true, false, false);
            
            $this->info('Waiting for messages. To exit press CTRL+C');
            
            $callback = function ($msg) {
                $this->info('Received prescription data: ' . $msg->body);
                $data = json_decode($msg->body, true);
                
                if (isset($data['hospital_prescription_id'])) {
                    // Check if already exists to avoid duplicates
                    $exists = ReceivedPrescription::where('hospital_prescription_id', $data['hospital_prescription_id'])->first();
                    
                    if (!$exists) {
                        $rx = ReceivedPrescription::create([
                            'hospital_prescription_id' => $data['hospital_prescription_id'],
                            'patient_name' => $data['patient_name'],
                            'status' => 'Pending'
                        ]);
                        
                        foreach ($data['items'] as $item) {
                            ReceivedPrescriptionItem::create([
                                'prescription_id' => $rx->id,
                                'medicine_name'   => $item['medicine_name'],
                                'quantity'        => $item['quantity'],
                                'instruction'     => $item['instruction'] ?? null,
                                'dispense_status' => 'pending',
                            ]);
                        }
                        $this->info("Saved Prescription #{$rx->hospital_prescription_id} to Pharmacy DB.");
                    } else {
                        $this->info("Prescription #{$data['hospital_prescription_id']} already exists.");
                    }
                }
            };
            
            $channel->basic_consume('prescription_queue', '', false, true, false, false, $callback);
            
            while ($channel->is_consuming()) {
                $channel->wait();
            }
            
            $channel->close();
            $connection->close();
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
