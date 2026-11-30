<?php

return [
    'stages' => [
        'assessment' => [
            'label' => 'Assessment',
            'groups' => [
                [
                    'key' => 'patient_information',
                    'title' => 'Patient information',
                    'fields' => [
                        ['key' => 'assessment_date', 'label' => 'Date of assessment', 'type' => 'date'],
                        ['key' => 'time_in', 'label' => 'Time in', 'type' => 'time'],
                        ['key' => 'time_out', 'label' => 'Time out', 'type' => 'time'],
                        ['key' => 'assessment_type', 'label' => 'Assessment type', 'type' => 'checks', 'options' => ['Initial', 'Admission', 'Routine', 'Focused', 'Emergency', 'Reassessment', 'Other'], 'other' => true],
                        ['key' => 'information_source', 'label' => 'Information source', 'type' => 'checks', 'options' => ['Patient', 'Relative / caregiver', 'Previous medical record', 'Referral documentation', 'Other'], 'other' => true],
                        ['key' => 'information_reliability', 'label' => 'Information reliability', 'type' => 'select', 'options' => ['Reliable', 'Partially reliable', 'Unreliable', 'Unable to assess']],
                        ['key' => 'condition_changed', 'label' => 'Condition changed since last visit?', 'type' => 'select', 'options' => ['No', 'Yes', 'First assessment', 'Unable to assess']],
                        ['key' => 'condition_change_details', 'label' => 'If yes, describe the change', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'presenting_complaints',
                    'title' => 'Presenting complaints',
                    'fields' => [
                        ['key' => 'complaints', 'label' => 'Select complaints', 'type' => 'multi_select', 'options' => ['Pain', 'Fever', 'Headache', 'Dizziness', 'Weakness', 'Fatigue', 'Difficulty breathing', 'Cough', 'Chest pain', 'Abdominal pain', 'Nausea', 'Vomiting', 'Diarrhoea', 'Constipation', 'Loss of appetite', 'Difficulty swallowing', 'Body swelling', 'Bleeding', 'Convulsions', 'Altered consciousness', 'Difficulty walking', 'Urinary complaints', 'Skin changes', 'Sleep disturbance', 'Anxiety', 'Other'], 'other' => true],
                        ['key' => 'complaint_details', 'label' => 'Onset, duration, severity, location, character, associated symptoms, and what makes it better or worse', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'history_presenting_illness',
                    'title' => 'History of presenting illness',
                    'fields' => [
                        ['key' => 'onset', 'label' => 'Onset', 'type' => 'select', 'options' => ['Sudden', 'Gradual', 'Recurrent', 'Other'], 'other' => true],
                        ['key' => 'progression', 'label' => 'Progression', 'type' => 'select', 'options' => ['Improving', 'Worsening', 'Static', 'Intermittent', 'Other'], 'other' => true],
                        ['key' => 'previous_episodes', 'label' => 'Previous episodes, treatment and response', 'type' => 'textarea'],
                        ['key' => 'associated_symptoms', 'label' => 'Associated symptoms, risk factors, and aggravating / relieving factors', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'past_medical_history',
                    'title' => 'Past medical history',
                    'fields' => [
                        ['key' => 'conditions', 'label' => 'Relevant conditions', 'type' => 'checks', 'options' => ['Hypertension', 'Diabetes mellitus', 'Asthma', 'Sickle cell disease', 'Epilepsy', 'Stroke', 'Heart disease', 'Kidney disease', 'Liver disease', 'Tuberculosis', 'HIV', 'Previous infections', 'Mental health history', 'Other'], 'other' => true],
                        ['key' => 'history_notes', 'label' => 'Additional history', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'surgical_admission_history',
                    'title' => 'Surgical and admission history',
                    'fields' => [
                        ['key' => 'history', 'label' => 'Relevant history', 'type' => 'checks', 'options' => ['Previous surgery', 'Surgical complications', 'Previous hospital admissions', 'Other'], 'other' => true],
                        ['key' => 'details', 'label' => 'Procedure, date, and details', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'medication_allergy_history',
                    'title' => 'Medication and allergy history',
                    'fields' => [
                        ['key' => 'medication_history', 'label' => 'Medication history', 'type' => 'checks', 'options' => ['Current medications reviewed', 'Previous medications reviewed', 'Medication adherence discussed', 'Other'], 'other' => true],
                        ['key' => 'current_medications', 'label' => 'Current / previous medication details', 'type' => 'textarea'],
                        ['key' => 'allergies', 'label' => 'Allergy status', 'type' => 'checks', 'options' => ['Drug allergy', 'Food allergy', 'Latex allergy', 'Other allergy', 'Unknown allergy status', 'No known allergies'], 'other' => true],
                        ['key' => 'allergy_reaction', 'label' => 'Allergen and nature of reaction', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'general_physical_assessment',
                    'title' => 'General physical assessment',
                    'fields' => [
                        ['key' => 'appearance', 'label' => 'Appearance', 'type' => 'checks', 'options' => ['Well-looking', 'Ill-looking', 'Acutely ill', 'Chronically ill', 'Distressed', 'Other'], 'other' => true],
                        ['key' => 'consciousness', 'label' => 'Consciousness', 'type' => 'checks', 'options' => ['Alert', 'Confused', 'Drowsy', 'Lethargic', 'Unconscious', 'Other'], 'other' => true],
                        ['key' => 'orientation', 'label' => 'Orientation', 'type' => 'checks', 'options' => ['Oriented to person', 'Oriented to place', 'Oriented to time', 'Disoriented', 'Not assessed', 'Other'], 'other' => true],
                        ['key' => 'skin', 'label' => 'Skin', 'type' => 'checks', 'options' => ['Normal', 'Pale', 'Jaundiced', 'Cyanosed', 'Flushed', 'Dry', 'Moist', 'Other'], 'other' => true],
                        ['key' => 'hydration', 'label' => 'Hydration', 'type' => 'checks', 'options' => ['Adequately hydrated', 'Dehydrated', 'Oedema present', 'Not assessed', 'Other'], 'other' => true],
                        ['key' => 'mobility', 'label' => 'Mobility', 'type' => 'checks', 'options' => ['Independent', 'Assisted', 'Bedridden', 'Wheelchair-dependent', 'Not assessed', 'Other'], 'other' => true],
                        ['key' => 'communication', 'label' => 'Communication', 'type' => 'checks', 'options' => ['Normal', 'Impaired speech', 'Non-verbal', 'Difficulty communicating', 'Other'], 'other' => true],
                        ['key' => 'pain', 'label' => 'Pain', 'type' => 'checks', 'options' => ['Absent', 'Mild', 'Moderate', 'Severe', 'Unable to assess', 'Other'], 'other' => true],
                    ],
                ],
                [
                    'key' => 'vital_signs',
                    'title' => 'Vital signs and measurements',
                    'description' => 'Enter only measurements taken for this assessment. Use the existing observations record where available to avoid duplicate charting.',
                    'fields' => [
                        ['key' => 'temperature', 'label' => 'Temperature (°C)', 'type' => 'number', 'step' => '0.1'],
                        ['key' => 'pulse', 'label' => 'Pulse rate (beats/min)', 'type' => 'number'],
                        ['key' => 'respiratory_rate', 'label' => 'Respiratory rate (breaths/min)', 'type' => 'number'],
                        ['key' => 'blood_pressure', 'label' => 'Blood pressure (mmHg)', 'type' => 'text'],
                        ['key' => 'oxygen_saturation', 'label' => 'Oxygen saturation (%)', 'type' => 'number', 'step' => '0.1'],
                        ['key' => 'pain_score', 'label' => 'Pain score', 'type' => 'number', 'min' => '0', 'max' => '10'],
                        ['key' => 'weight', 'label' => 'Weight (kg)', 'type' => 'number', 'step' => '0.1'],
                        ['key' => 'height', 'label' => 'Height (cm)', 'type' => 'number', 'step' => '0.1'],
                        ['key' => 'blood_glucose', 'label' => 'Blood glucose', 'type' => 'text'],
                        ['key' => 'measurement_notes', 'label' => 'Test type, units, date/time, and measurement notes', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'systemic_assessment',
                    'title' => 'Systemic assessment',
                    'fields' => [
                        ['key' => 'respiratory', 'label' => 'Respiratory system', 'type' => 'system'],
                        ['key' => 'cardiovascular', 'label' => 'Cardiovascular system', 'type' => 'system'],
                        ['key' => 'gastrointestinal', 'label' => 'Gastrointestinal system', 'type' => 'system'],
                        ['key' => 'central_nervous', 'label' => 'Central nervous system', 'type' => 'system'],
                        ['key' => 'musculoskeletal', 'label' => 'Musculoskeletal system', 'type' => 'system'],
                        ['key' => 'genitourinary', 'label' => 'Genitourinary system', 'type' => 'system'],
                        ['key' => 'integumentary', 'label' => 'Integumentary system', 'type' => 'system'],
                        ['key' => 'endocrine', 'label' => 'Endocrine system', 'type' => 'system'],
                        ['key' => 'reproductive', 'label' => 'Reproductive system', 'type' => 'system'],
                        ['key' => 'ear_nose_throat', 'label' => 'Ear, nose and throat', 'type' => 'system'],
                        ['key' => 'eyes', 'label' => 'Eyes', 'type' => 'system'],
                    ],
                ],
                [
                    'key' => 'nutrition_psychosocial_function',
                    'title' => 'Nutrition, psychological, social, and functional assessment',
                    'fields' => [
                        ['key' => 'nutrition', 'label' => 'Nutrition', 'type' => 'checks', 'options' => ['Well-nourished', 'Undernourished', 'Nutritional risk', 'Normal appetite', 'Reduced appetite', 'Poor oral intake', 'Difficulty swallowing', 'Feeding assistance required', 'Other'], 'other' => true],
                        ['key' => 'psychological', 'label' => 'Psychological', 'type' => 'checks', 'options' => ['Calm', 'Anxious', 'Fearful', 'Depressed mood', 'Agitated', 'Confused', 'Cooperative', 'Uncooperative', 'Other'], 'other' => true],
                        ['key' => 'social_spiritual', 'label' => 'Social and spiritual', 'type' => 'checks', 'options' => ['Family support available', 'Limited family support', 'Social isolation', 'Financial concerns', 'Caregiver available', 'Caregiver unavailable', 'Spiritual needs identified', 'Requests spiritual support', 'No specific spiritual needs expressed', 'Other'], 'other' => true],
                        ['key' => 'activities_daily_living', 'label' => 'Activities of daily living', 'type' => 'checks', 'options' => ['Feeding', 'Bathing', 'Dressing', 'Grooming', 'Toileting', 'Transferring', 'Walking', 'Personal hygiene', 'Other'], 'other' => true],
                        ['key' => 'functional_assistance', 'label' => 'Level of assistance / functional notes', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'investigations_summary',
                    'title' => 'Investigations and assessment summary',
                    'fields' => [
                        ['key' => 'investigations', 'label' => 'Available results', 'type' => 'checks', 'options' => ['Laboratory results reviewed', 'Imaging results reviewed', 'Microbiology results reviewed', 'Bedside investigations reviewed', 'Other diagnostic findings', 'Not available'], 'other' => true],
                        ['key' => 'investigation_notes', 'label' => 'Result references / notes (link to existing results where available)', 'type' => 'textarea'],
                        ['key' => 'significant_positive_findings', 'label' => 'Significant positive findings', 'type' => 'textarea'],
                        ['key' => 'significant_negative_findings', 'label' => 'Significant negative findings', 'type' => 'textarea'],
                        ['key' => 'identified_needs', 'label' => 'Identified patient needs and immediate concerns', 'type' => 'textarea'],
                        ['key' => 'assessment_notes', 'label' => 'Additional nursing assessment notes', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],
        'diagnosis' => [
            'label' => 'Nursing diagnosis',
            'groups' => [
                [
                    'key' => 'diagnosis_details',
                    'title' => 'Nursing diagnosis',
                    'description' => 'Select relevant concerns or describe the nursing need in your own words. Confirm terminology with local clinical leadership before routine use.',
                    'fields' => [
                        ['key' => 'diagnosis_type', 'label' => 'Diagnosis type', 'type' => 'select', 'options' => ['Actual nursing diagnosis', 'Risk nursing diagnosis', 'Health-promotion diagnosis', 'Syndrome diagnosis, where applicable', 'Other'], 'other' => true],
                        ['key' => 'diagnoses', 'label' => 'Select nursing concerns', 'type' => 'checks', 'options' => ['Ineffective airway clearance', 'Impaired gas exchange', 'Ineffective breathing pattern', 'Decreased cardiac output', 'Activity intolerance', 'Imbalanced nutrition', 'Inadequate nutritional intake', 'Deficient fluid volume', 'Excess fluid volume', 'Risk for electrolyte imbalance', 'Constipation', 'Diarrhoea', 'Impaired urinary elimination', 'Acute pain', 'Chronic pain', 'Impaired comfort', 'Impaired physical mobility', 'Impaired walking', 'Impaired skin integrity', 'Risk for pressure injury', 'Impaired tissue integrity', 'Risk for infection', 'Risk for injury', 'Risk for falls', 'Acute confusion', 'Impaired physical functioning', 'Anxiety', 'Fear', 'Ineffective coping', 'Insomnia', 'Disturbed sleep pattern', 'Bathing self-care deficit', 'Feeding self-care deficit', 'Dressing self-care deficit', 'Toileting self-care deficit', 'Impaired verbal communication', 'Inadequate health knowledge', 'Social isolation', 'Impaired social interaction', 'Spiritual distress', 'Other'], 'other' => true],
                        ['key' => 'respiratory_diagnoses', 'label' => 'Respiratory diagnoses', 'type' => 'checks', 'options' => ['Ineffective airway clearance', 'Impaired gas exchange', 'Ineffective breathing pattern', 'Other'], 'other' => true],
                        ['key' => 'cardiovascular_diagnoses', 'label' => 'Cardiovascular diagnoses', 'type' => 'checks', 'options' => ['Decreased cardiac output', 'Activity intolerance', 'Other'], 'other' => true],
                        ['key' => 'nutrition_diagnoses', 'label' => 'Nutrition diagnoses', 'type' => 'checks', 'options' => ['Imbalanced nutrition', 'Inadequate nutritional intake', 'Other'], 'other' => true],
                        ['key' => 'fluid_electrolyte_diagnoses', 'label' => 'Fluid and electrolyte diagnoses', 'type' => 'checks', 'options' => ['Deficient fluid volume', 'Excess fluid volume', 'Risk for electrolyte imbalance', 'Other'], 'other' => true],
                        ['key' => 'elimination_diagnoses', 'label' => 'Elimination diagnoses', 'type' => 'checks', 'options' => ['Constipation', 'Diarrhoea', 'Impaired urinary elimination', 'Other'], 'other' => true],
                        ['key' => 'pain_comfort_diagnoses', 'label' => 'Pain and comfort diagnoses', 'type' => 'checks', 'options' => ['Acute pain', 'Chronic pain', 'Impaired comfort', 'Other'], 'other' => true],
                        ['key' => 'mobility_diagnoses', 'label' => 'Mobility diagnoses', 'type' => 'checks', 'options' => ['Impaired physical mobility', 'Impaired walking', 'Activity intolerance', 'Other'], 'other' => true],
                        ['key' => 'skin_wound_diagnoses', 'label' => 'Skin and wound diagnoses', 'type' => 'checks', 'options' => ['Impaired skin integrity', 'Risk for pressure injury', 'Impaired tissue integrity', 'Other'], 'other' => true],
                        ['key' => 'infection_safety_diagnoses', 'label' => 'Infection and safety diagnoses', 'type' => 'checks', 'options' => ['Risk for infection', 'Risk for injury', 'Risk for falls', 'Other'], 'other' => true],
                        ['key' => 'neurological_diagnoses', 'label' => 'Neurological diagnoses', 'type' => 'checks', 'options' => ['Acute confusion', 'Impaired physical functioning', 'Other'], 'other' => true],
                        ['key' => 'psychological_diagnoses', 'label' => 'Psychological diagnoses', 'type' => 'checks', 'options' => ['Anxiety', 'Fear', 'Ineffective coping', 'Other'], 'other' => true],
                        ['key' => 'sleep_diagnoses', 'label' => 'Sleep diagnoses', 'type' => 'checks', 'options' => ['Insomnia', 'Disturbed sleep pattern', 'Other'], 'other' => true],
                        ['key' => 'self_care_diagnoses', 'label' => 'Self-care diagnoses', 'type' => 'checks', 'options' => ['Bathing self-care deficit', 'Feeding self-care deficit', 'Dressing self-care deficit', 'Toileting self-care deficit', 'Other'], 'other' => true],
                        ['key' => 'communication_diagnoses', 'label' => 'Communication diagnoses', 'type' => 'checks', 'options' => ['Impaired verbal communication', 'Other'], 'other' => true],
                        ['key' => 'knowledge_psychosocial_diagnoses', 'label' => 'Knowledge and psychosocial diagnoses', 'type' => 'checks', 'options' => ['Inadequate health knowledge', 'Social isolation', 'Impaired social interaction', 'Spiritual distress', 'Other'], 'other' => true],
                        ['key' => 'related_factors', 'label' => 'Related factors / contributing factors', 'type' => 'textarea'],
                        ['key' => 'defining_characteristics', 'label' => 'Defining characteristics or risk factors', 'type' => 'textarea'],
                        ['key' => 'supporting_findings', 'label' => 'Supporting assessment findings', 'type' => 'textarea'],
                        ['key' => 'priority', 'label' => 'Priority', 'type' => 'select', 'options' => ['Immediate', 'High', 'Moderate', 'Low']],
                        ['key' => 'additional_diagnoses', 'label' => 'Additional nursing diagnoses / notes', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],
        'intervention' => [
            'label' => 'Intervention',
            'groups' => [
                [
                    'key' => 'planned_interventions',
                    'title' => 'Intervention plan',
                    'fields' => [
                        ['key' => 'priority_of_care', 'label' => 'Priority of care', 'type' => 'select', 'options' => ['Immediate care', 'High-priority care', 'Routine nursing care', 'Preventive care', 'Supportive care', 'Rehabilitation care', 'Palliative care', 'Other'], 'other' => true],
                        ['key' => 'interventions', 'label' => 'Select planned nursing interventions', 'type' => 'checks', 'options' => ['Monitoring and observation', 'Medication-related nursing care (as prescribed)', 'Personal hygiene and comfort', 'Nutrition and feeding', 'Fluid management', 'Wound and skin care', 'Mobility and positioning', 'Respiratory care', 'Elimination and bowel care', 'Infection prevention', 'Patient education', 'Psychological support', 'Family education', 'Safety and fall prevention', 'Discharge planning', 'Referral and multidisciplinary coordination', 'Other'], 'other' => true],
                        ['key' => 'intervention_details', 'label' => 'Specific planned and performed nursing actions', 'type' => 'textarea'],
                        ['key' => 'frequency', 'label' => 'Frequency', 'type' => 'select', 'options' => ['Once daily', 'Twice daily', 'Three times daily', 'Four times daily', 'Every specified number of hours', 'As prescribed', 'As required (PRN)', 'Other'], 'other' => true],
                        ['key' => 'schedule_details', 'label' => 'Schedule, responsible nurse, expected result, and instructions', 'type' => 'textarea'],
                        ['key' => 'implementation_status', 'label' => 'Intervention status', 'type' => 'select', 'options' => ['Not started', 'Completed', 'Partially completed', 'Not completed', 'Withheld']],
                        ['key' => 'patient_response', 'label' => 'Patient response', 'type' => 'select', 'options' => ['Improved', 'Unchanged', 'Deteriorated', 'Unable to assess']],
                        ['key' => 'reason_not_completed', 'label' => 'Reason not completed / withheld', 'type' => 'select', 'options' => ['Patient refused', 'Clinical condition changed', 'Contraindicated', 'Order unavailable', 'Equipment unavailable', 'Other'], 'other' => true],
                        ['key' => 'intervention_remarks', 'label' => 'Date/time, remarks, and relevant escalation / communication', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'monitoring_observation',
                    'title' => 'Observation and monitoring',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select monitoring actions', 'type' => 'checks', 'options' => ['Monitor vital signs', 'Assess consciousness', 'Observe respiratory pattern', 'Monitor pain', 'Monitor fluid balance', 'Monitor blood glucose', 'Monitor nutritional intake', 'Monitor urine output', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Monitoring schedule and escalation limits', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'medication_care',
                    'title' => 'Medication-related nursing care',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select medication-care actions', 'type' => 'checks', 'options' => ['Administer prescribed medication', 'Verify medication orders', 'Monitor therapeutic response', 'Observe for adverse reactions', 'Document medication administration', 'Report medication-related concerns', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Medication-care notes (follow authorised orders and local policy)', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'personal_care',
                    'title' => 'Personal care and nutrition',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select personal-care actions', 'type' => 'checks', 'options' => ['Assist with bathing', 'Oral hygiene', 'Perineal care', 'Bed making', 'Grooming', 'Maintain personal hygiene', 'Assist with feeding', 'Monitor food intake', 'Provide prescribed dietary support', 'Monitor feeding tolerance', 'Document nutritional intake', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Care instructions and assistance required', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'fluid_management',
                    'title' => 'Fluid management',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select fluid-management actions', 'type' => 'checks', 'options' => ['Monitor fluid intake', 'Monitor fluid output', 'Maintain fluid balance chart', 'Monitor hydration status', 'Administer prescribed fluids', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Fluid-management instructions', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'wound_skin_care',
                    'title' => 'Wound and skin care',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select wound and skin-care actions', 'type' => 'checks', 'options' => ['Assess wound', 'Perform prescribed wound care', 'Document wound appearance', 'Monitor wound healing', 'Prevent pressure injuries', 'Maintain skin hygiene', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Wound / skin-care instructions', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'mobility_positioning',
                    'title' => 'Positioning, mobility, and safety',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select mobility and safety actions', 'type' => 'checks', 'options' => ['Reposition patient', 'Maintain appropriate positioning', 'Assist with ambulation', 'Assist with mobility', 'Perform prescribed exercises', 'Maintain fall precautions', 'Maintain safe environment', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Mobility aids, assistance, and precautions', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'respiratory_care',
                    'title' => 'Respiratory care',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select respiratory-care actions', 'type' => 'checks', 'options' => ['Assess respiratory status', 'Position for respiratory comfort', 'Provide prescribed oxygen therapy', 'Monitor oxygen saturation', 'Assist with prescribed respiratory exercises', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Respiratory-care notes and escalation', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'elimination_infection',
                    'title' => 'Elimination and infection prevention',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select care actions', 'type' => 'checks', 'options' => ['Assist with toileting', 'Monitor urine output', 'Document bowel movements', 'Monitor bowel function', 'Provide catheter care where indicated', 'Perform hand hygiene', 'Maintain aseptic technique', 'Apply appropriate infection-control precautions', 'Maintain environmental hygiene', 'Follow isolation protocols where indicated', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Elimination / infection-control notes', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'psychological_education',
                    'title' => 'Psychological support and education',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select support and education actions', 'type' => 'checks', 'options' => ['Provide reassurance', 'Offer emotional support', 'Practice therapeutic communication', 'Encourage patient participation', 'Provide privacy and dignity', 'Explain treatment plan', 'Provide medication education', 'Educate on disease prevention', 'Provide dietary education', 'Explain follow-up instructions', 'Educate family / caregivers', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Support and education notes', 'type' => 'textarea'],
                    ],
                ],
                [
                    'key' => 'escalation_discharge',
                    'title' => 'Escalation, discharge, and continuity',
                    'fields' => [
                        ['key' => 'actions', 'label' => 'Select continuity actions', 'type' => 'checks', 'options' => ['Monitor for deterioration', 'Escalate clinical concerns', 'Initiate appropriate emergency response', 'Prepare discharge education', 'Provide medication instructions', 'Explain follow-up appointments', 'Educate on home care', 'Communicate outstanding care needs', 'Coordinate referrals', 'Other'], 'other' => true],
                        ['key' => 'notes', 'label' => 'Escalation / referral details and person contacted', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],
        'outcome' => [
            'label' => 'Outcome',
            'groups' => [
                [
                    'key' => 'expected_outcomes',
                    'title' => 'Expected outcome and goals',
                    'fields' => [
                        ['key' => 'goals', 'label' => 'Select expected outcomes', 'type' => 'checks', 'options' => ['Pain reduction', 'Improved breathing', 'Improved airway clearance', 'Improved hydration', 'Improved nutritional intake', 'Improved mobility', 'Improved wound healing', 'Prevention of infection', 'Improved sleep', 'Reduced anxiety', 'Improved elimination', 'Improved self-care', 'Improved patient knowledge', 'Prevention of complications', 'Other'], 'other' => true],
                        ['key' => 'timeframe', 'label' => 'Target timeframe', 'type' => 'select', 'options' => ['Within 30 minutes', 'Within 1 hour', 'Within 6 hours', 'Within 12 hours', 'Within 24 hours', 'Within 48 hours', 'Within 3 days', 'Within 5 days', 'Within 7 days', 'Before discharge', 'During follow-up', 'Other'], 'other' => true],
                        ['key' => 'short_term_timeframe', 'label' => 'Short-term goal timeframe', 'type' => 'select', 'options' => ['Within 30 minutes', 'Within 1 hour', 'Within 6 hours', 'Within 12 hours', 'Within 24 hours', 'Within 48 hours', 'Other'], 'other' => true],
                        ['key' => 'long_term_timeframe', 'label' => 'Long-term goal timeframe', 'type' => 'select', 'options' => ['Within 3 days', 'Within 5 days', 'Within 7 days', 'Before discharge', 'During follow-up', 'Other'], 'other' => true],
                        ['key' => 'specific_outcome', 'label' => 'Specific outcome (what should improve?)', 'type' => 'textarea'],
                        ['key' => 'measurable_indicator', 'label' => 'Measurable indicator / target', 'type' => 'textarea'],
                        ['key' => 'relevant_objective', 'label' => 'Relevant clinical objective', 'type' => 'textarea'],
                        ['key' => 'measurement_method', 'label' => 'How and when will progress be measured?', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],
        'evaluation' => [
            'label' => 'Evaluation',
            'groups' => [
                [
                    'key' => 'evaluation_review',
                    'title' => 'Evaluation and next steps',
                    'fields' => [
                        ['key' => 'goal_achievement', 'label' => 'Goal achievement', 'type' => 'select', 'options' => ['Goal fully achieved', 'Goal partially achieved', 'Goal not achieved', 'Goal exceeded', 'Goal not yet due', 'Unable to evaluate']],
                        ['key' => 'clinical_response', 'label' => 'Patient clinical response', 'type' => 'select', 'options' => ['Improved', 'Stable', 'No significant change', 'Deteriorated', 'New symptoms developed', 'Complications identified']],
                        ['key' => 'reassessment', 'label' => 'Reassessment completed', 'type' => 'checks', 'options' => ['Vital signs', 'Pain', 'Consciousness', 'Respiratory status', 'Nutrition', 'Hydration', 'Mobility', 'Wound condition', 'Elimination', 'Psychological status', 'Functional ability', 'Other'], 'other' => true],
                        ['key' => 'intervention_effectiveness', 'label' => 'Intervention effectiveness', 'type' => 'select', 'options' => ['Effective', 'Partially effective', 'Ineffective', 'Not implemented', 'No longer indicated']],
                        ['key' => 'further_action', 'label' => 'Further nursing action', 'type' => 'checks', 'options' => ['Continue existing care plan', 'Modify nursing interventions', 'Modify expected outcomes', 'Change nursing diagnosis', 'Add new nursing diagnosis', 'Discontinue resolved nursing diagnosis', 'Escalate care', 'Refer to another healthcare professional', 'Prepare for discharge', 'Other'], 'other' => true],
                        ['key' => 'progress_summary', 'label' => 'Patient progress, goals met / unmet, reasons, new problems, and recommendations', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],
    ],
];
