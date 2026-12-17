<?php
use CRM_Contract_ExtensionUtil as E;

return [
  'type' => 'search',
  'title' => E::ts('Membership Contracts'),
  'placement' => [
    'contact_summary_tab',
  ],
  'placement_filters' => [
    'contact_type' => ['Individual'],
  ],
  'icon' => 'fa-id-badge',
  'locale' => ['en_US'],
];
