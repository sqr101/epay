<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaxTypes extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('tax_types')->insert([
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax', 'account_code' => '4-01-01-050-51-01', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax - Additional (Gross Receipt)', 'account_code' => '4-01-01-050-51-02', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax - Additional (Other Receipt)', 'account_code' => '4-01-01-050-51-02', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax - Additional (Assessed Value)', 'account_code' => '4-01-01-050-51-02', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax - Additional (Profession)', 'account_code' => '4-01-01-050-51-02', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax - Additional (Real Property)', 'account_code' => '4-01-01-050-51-02', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Community Tax Certificate', 'description' => 'Community Tax - Penalty', 'account_code' => '4-01-05-010-01', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Business Tax', 'account_code' => '4-01-03-030-001b', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Fixed Business Tax', 'account_code' => '82-0001', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Franchise Tax', 'account_code' => 'CBPLD-014', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Printer\'s/Publisher\'s Tax', 'account_code' => 'CBPLD-015', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Amusement Tax', 'account_code' => 'CTD-012', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Delinquency Tax', 'account_code' => '4-01-03-030-009', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Applied Tax Credit', 'account_code' => 'CBPLD-017', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Tax Credit', 'account_code' => 'CBPLD-016', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Delivery Truck/Van', 'description' => 'Delivery Van/Truck Tax', 'account_code' => 'CTD-013', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Deficiency from Previous year (MP)', 'account_code' => '4-01-03-030-582-0003', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Mayor\'s Permit Fee', 'account_code' => 'CBPLD-018', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Log Pond License Fee', 'account_code' => 'CBPLD-019', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Wharf License Fee', 'account_code' => 'CBPLD-020', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Lumber Yard License Fee', 'account_code' => 'CBPLD-021', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Lumber Mill License Fee', 'account_code' => 'CBPLD-022', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Permit Fee on Cold Storage', 'account_code' => 'CBPLD-023', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Permit Fee on Refrigerating Cases', 'account_code' => 'CBPLD-024', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'CHO Imposition Fees', 'description' => 'Health Certificate Fee', 'account_code' => 'CHD-017', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Storage/Sale Fee of Flammable Substance', 'account_code' => 'CBPLD-025', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Fish Cage License Fee', 'account_code' => 'CBPLD-026', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Fire Safety Inspection Certificate', 'description' => 'Fire Fee', 'account_code' => '010-605', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Business Sticker', 'account_code' => 'CBPLD-027', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Business Permit Registration Plate', 'account_code' => 'CBPLD-028', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Delivery Truck/Van', 'description' => 'Delivery Van/Truck Sticker Fee', 'account_code' => 'CTD-014', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Sealing/Licensing Fee', 'account_code' => 'CTD-015', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Insurance Service Charge', 'account_code' => '4-02-01-010-002', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'CENRO Imposition Fees', 'description' => 'CENR Seminar Fee', 'account_code' => 'CENRD-032', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'CENRO Imposition Fees', 'description' => 'Environmental Clearance Certificate Fee', 'account_code' => 'CENRD-033', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Business Tax Clearance Certification Fee', 'account_code' => 'CBPLD-029', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Anti-Human Trafficking Sticker Fee', 'account_code' => 'CBPLD-030', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'RPT Clearance Fee', 'account_code' => 'CTD-016', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Tax Map Fee', 'account_code' => 'CBPLD-031', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Locational Clearance Application Fee', 'account_code' => 'CBMD-147', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Locational Clearance Processing Fee', 'account_code' => 'CBMD-148', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Garbage Fee', 'account_code' => 'CENRD-034', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Delivery Truck/Van', 'description' => 'Delivery Van/Truck Fee', 'account_code' => 'CTD-017', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Mayor\'s Permit Fee', 'description' => 'Signboard/Billboard Fee', 'account_code' => 'CBMD-149', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Business Inspection Fee', 'account_code' => 'CBPLD-032', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'CHO Imposition Fees', 'description' => 'Sanitary Permit Fee', 'account_code' => 'CHD-016', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'CHO Imposition Fees', 'description' => 'Sanitary Inspection Fee', 'account_code' => 'CHD-015', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Fire Safety Inspection Certificate', 'description' => 'Fire Safety Inspection Fee - National', 'account_code' => 'BFP-001', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Engineering Inspection Fees', 'description' => 'Signboard Fee', 'account_code' => 'CBMD-150', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Engineering Inspection Fees', 'description' => 'Annual Building Inspection Fee', 'account_code' => 'CBMD-151', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Engineering Inspection Fees', 'description' => 'Annual Electrical Inspection Fee', 'account_code' => 'CBMD-152', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Engineering Inspection Fees', 'description' => 'Annual Mechanical Inspection Fee', 'account_code' => 'CBMD-153', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Engineering Inspection Fees', 'description' => 'Annual Plumbing Inspection Fee', 'account_code' => 'CBMD-154', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Meat Inspection Fee (NMIC)', 'account_code' => 'CAVD-010', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Business Taxes', 'description' => 'Business Tax - Misc', 'account_code' => '4-01-03-030-0001b', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Barangay Clearance Fees', 'description' => 'Barangay Clearance Fee', 'account_code' => '01-BC', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Registration Fee (Transfer/Change)', 'description' => 'Change of Business Name', 'account_code' => 'CBPLD-034', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Registration Fee (Transfer/Change)', 'description' => 'Change of Business Ownership', 'account_code' => 'CBPLD-035', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Registration Fee (Transfer/Change)', 'description' => 'Change Business Address', 'account_code' => 'CBPLD-036', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Registration Fee (Transfer/Change)', 'description' => 'Change Line of Business', 'account_code' => 'CBPLD-037', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Administrative Fine', 'description' => 'Penalty Fee - No Mayor\'s Permit', 'account_code' => '4542', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Administrative Fine', 'description' => 'Penalty Fee - Non-display of Mayor\'s Permit', 'account_code' => '55212', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Re-Assessment Fee', 'account_code' => 'CBPLD-038', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Other Fees and Charges', 'description' => 'Surcharge from Current Year', 'account_code' => 'CBPLD-039', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Fire Safety Inspection Certificate', 'description' => 'Reprinting Fee', 'account_code' => 'CBPLD-040', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Fire Safety Inspection Certificate', 'description' => 'Verification Fee', 'account_code' => 'CBPLD-042', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Fire Safety Inspection Certificate', 'description' => 'Surcharge', 'account_code' => 'CBPLD-041', 'created_at' => now(), 'updated_at' => now()],
      ['type' => 'Fire Safety Inspection Certificate', 'description' => 'Interest', 'account_code' => '4-01-03-030-582-01', 'created_at' => now(), 'updated_at' => now()],
    ]);
  }
}
