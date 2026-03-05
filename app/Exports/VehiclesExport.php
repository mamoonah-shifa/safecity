<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class VehiclesExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    use Exportable;
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Split the data into chunks of 1,048,576 rows
        $maxRowsPerSheet = 1048576;
        $sheetsData = [];

        // Split the data into multiple sheets if necessary
        $chunks = $this->data->chunk($maxRowsPerSheet);

        foreach ($chunks as $index => $chunk) {
            // Store each chunk (sheet data) into $sheetsData
            $sheetsData[] = $chunk;
        }

        // Return a Collection containing the sheet data
        return collect($sheetsData);  // Wrap $sheetsData into a Collection
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        $customHeading = [
            [
                'Event details',
                'Event details',
                'Event details',
                'Event details',
                'Event details',
                'Event details',
                'Event details',
                'Event details',
                'Event details',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'ANPR Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'Excise Data',
                'FR Data',
                'FR Data',
                'FR Data',
                'FR Data',
                'FR Data',
                'FR Data',
                'FR Data',
                'FR Data',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'AVLC',
                'AVLC',
                'AVLC',
                'AVLC',
                'AVLC',
                'AVLC'
            ],
        ];

        $mainHeadings = [
            "alert_type_id",
            "high_alert",
            "location_id",
            "location_id_name",
            "location_lat",
            "location_long",
            "camera_id",
            "camera_id_name",
            "extra_note",
            "anpr_snapped_dt",
            "anpr_reference_location_id",
            "anpr_reference_camera_id",
            "anpr_vehicle_speed",
            "anpr_vehicle_numplate",
            "anpr_vehicle_type",
            "anpr_vehicle_color",
            "anpr_vehicle_manufacturer",
            "anpr_vehicle_model",
            "anpr_violation_details",
            "anpr_snapped_photo_path",
            "anpr_numplate_photo_path",
            "anpr_video_url",
            "anpr_camera_1_lat",
            "anpr_camera_1_long",
            "anpr_camera_2_lat",
            "anpr_camera_2_long",
            "anpr_camera_3_lat",
            "anpr_camera_3_long",
            "anpr_vehicle_1_lat",
            "anpr_vehicle_1_long",
            "anpr_vehicle_2_lat",
            "anpr_vehicle_2_long",
            "anpr_vehicle_3_lat",
            "anpr_vehicle_3_long",
            "ex_book_number",
            "ex_registration_date",
            "ex_latest_tax_paid",
            "ex_chassis_number",
            "ex_manufacturer_name",
            "ex_engine_number",
            "ex_model_year",
            "ex_color",
            "ex_anpr_vehicle_type",
            "ex_owner_name",
            "ex_owner_address",
            "ex_owner_mobile_number",
            "ex_owner_type",
            "ex_cplc_status",
            "cro_id",
            "cro_criminal_name",
            "cro_similarity",
            "cro_snapped_photo_path",
            "cro_reference_photo_path",
            "cro_age",
            "cro_gender",
            "cro_details",
            "violation_ids",
            "violation_name",
            "violations_count",
            "latest_action_id",
            "latest_action_id_name",
            "latest_action_remarks",
            "latest_action_medias",
            "latest_action_user_id",
            "latest_action_user_id_name",
            "latest_action_dt",
            "latest_ack_user_id",
            "latest_ack_user_id_name",
            "latest_ack_dt",
            "latest_reviewed_by_user_id",
            "latest_reviewed_by_user_id_name",
            "latest_reviewed_datetime",
            "is_reviewed",
            "vehicle_action_count",
            "vehicle_ack_count",
            "vehicle_missed_count",
            "missed_location_ids",
            "forward_location_ids",
            "feed_data",
            "created_at",
            "updated_at",
            "avlc_crime",
            "avlc_status",
            "avlc_fir_num",
            "avlc_fir_date",
            "avlc_police_station",
            "avlc_registration_num"
        ];

        return array_merge($customHeading, [$mainHeadings]);
    }
    /**
     * This method is used to append the new sheet data.
     *
     * @param Worksheet $sheet
     * @param array $rows
     * @return void
     */
    public function appendSheetData(Worksheet $sheet, array $rows)
    {
        $sheet->fromArray($rows, null, 'A2');
    }

    /**
     * @return void
     */
    public function map($rows)
    {
        // Iterate over each sheet data
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load('path/to/excel');
        foreach ($rows as $index => $sheetData) {
            $sheet = $spreadsheet->createSheet($index);
            $this->appendSheetData($sheet, $sheetData);
        }
    }
}
