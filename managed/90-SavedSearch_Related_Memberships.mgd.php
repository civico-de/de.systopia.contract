<?php
/*
 * Copyright (C) 2025 SYSTOPIA GmbH
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU Affero General Public License as published by
 *  the Free Software Foundation in version 3.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU Affero General Public License for more details.
 *
 *  You should have received a copy of the GNU Affero General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

declare(strict_types = 1);

use CRM_Contract_ExtensionUtil as E;

return [
  [
    'name' => 'SavedSearch_Membership_Contracts',
    'entity' => 'SavedSearch',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Membership_Contracts',
        'label' => E::ts('Membership Contracts'),
        'api_entity' => 'Membership',
        'api_params' => [
          'version' => 4,
          'select' => [
            'id',
            'status_id:label',
            'membership_type_id:label',
            'is_primary_member',
            'start_date',
            'join_date',
            'end_date',
            'membership_payment.payment_instrument:label',
            'membership_payment.membership_annual',
            'Membership_ContributionRecur_membership_recurring_contribution_01.amount',
          ],
          'orderBy' => [],
          'where' => [
            [
              'is_primary_member',
              '=',
              TRUE,
            ],
          ],
          'groupBy' => [],
          'join' => [
            [
              'ContributionRecur AS Membership_ContributionRecur_membership_recurring_contribution_01',
              'LEFT',
              [
                'membership_payment.membership_recurring_contribution',
                '=',
                'Membership_ContributionRecur_membership_recurring_contribution_01.id',
              ],
            ],
          ],
          'having' => [],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'SavedSearch_Secondary_Memberships_of_Contracts',
    'entity' => 'SavedSearch',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Secondary_Memberships_of_Contracts',
        'label' => E::ts('Secondary Memberships of Contracts'),
        'api_entity' => 'Membership',
        'api_params' => [
          'version' => 4,
          'select' => [
            'owner_membership_id',
            'contact_id.sort_name',
            'membership_type_id:label',
            'start_date',
            'end_date',
            'id',
          ],
          'orderBy' => [],
          'where' => [
            [
              'is_primary_member',
              '=',
              FALSE,
            ],
          ],
          'groupBy' => [],
          'join' => [],
          'having' => [],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'SavedSearch_Secondary_Memberships_of_Contracts_SearchDisplay_Related_memberships',
    'entity' => 'SearchDisplay',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Related_memberships',
        'label' => E::ts('Related memberships'),
        'saved_search_id.name' => 'Secondary_Memberships_of_Contracts',
        'type' => 'table',
        'settings' => [
          'description' => NULL,
          'sort' => [],
          'limit' => 50,
          'pager' => [],
          'placeholder' => 5,
          'actions' => FALSE,
          'classes' => [
            'table',
            'table-striped',
          ],
          'columnMode' => 'custom',
          'columns' => [
            [
              'type' => 'field',
              'key' => 'contact_id.sort_name',
              'label' => 'Contact Sort Name',
              'sortable' => TRUE,
              'link' => [
                'path' => '',
                'entity' => 'Contact',
                'action' => 'view',
                'join' => 'contact_id',
                'target' => '',
                'task' => '',
              ],
              'title' => 'View Contact',
            ],
            [
              'type' => 'field',
              'key' => 'membership_type_id:label',
              'label' => 'Membership Type',
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'start_date',
              'label' => 'Membership Start Date',
              'sortable' => TRUE,
              'format' => 'dateformatshortdate',
            ],
            [
              'type' => 'field',
              'key' => 'end_date',
              'label' => 'Membership Expiration Date',
              'sortable' => TRUE,
              'format' => 'dateformatshortdate',
            ],
            [
              'size' => 'btn-xs',
              'links' => [
                [
                  'entity' => 'Membership',
                  'text' => 'View',
                  'icon' => 'fa-external-link',
                  'target' => 'crm-popup',
                  'action' => 'view',
                  'style' => 'default',
                  'join' => '',
                  'path' => '',
                  'task' => '',
                  'conditions' => [],
                ],
                [
                  'style' => 'danger',
                  'text' => 'End',
                  'icon' => 'fa-external-link',
                  'conditions' => [],
                  'path' => 'civicrm/contract/related-membership/end#?ContractRelatedMembership1=[id]',
                  'task' => '',
                  'entity' => '',
                  'action' => '',
                  'join' => '',
                  'target' => 'crm-popup',
                ],
              ],
              'type' => 'buttons',
              'alignment' => 'text-right',
            ],
          ],
          'toolbar' => [
            [
              'entity' => '',
              'text' => 'Add Related Membership',
              'icon' => 'fa-external-link',
              'target' => 'crm-popup',
              'action' => '',
              'style' => 'success',
              'join' => '',
              'path' => 'civicrm/contract/related-membership/add#?contract_id=[owner_membership_id]',
              'task' => '',
              'conditions' => [],
            ],
          ],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'SavedSearch_Contract_History',
    'entity' => 'SavedSearch',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contract_History',
        'label' => E::ts('Contract History'),
        'api_entity' => 'Activity',
        'api_params' => [
          'version' => 4,
          'select' => [
            'contract_activity.contract_id',
            'activity_date_time',
            'subject',
            'activity_type_id:label',
            'status_id:label',
            'id',
          ],
          'orderBy' => [],
          'where' => [
            [
              'contract_activity.contract_id',
              'IS NOT EMPTY',
            ],
          ],
          'groupBy' => [],
          'join' => [],
          'having' => [],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'SavedSearch_Contract_History_SearchDisplay_Contract_History_Table_1',
    'entity' => 'SearchDisplay',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Contract_History_Table_1',
        'label' => E::ts('Contract History Table 1'),
        'saved_search_id.name' => 'Contract_History',
        'type' => 'table',
        'settings' => [
          'description' => NULL,
          'sort' => [
            [
              'activity_date_time',
              'DESC',
            ],
          ],
          'limit' => 50,
          'pager' => [],
          'placeholder' => 5,
          'actions' => TRUE,
          'classes' => [
            'table',
            'table-striped',
          ],
          'columnMode' => 'custom',
          'actions_display_mode' => 'menu',
          'columns' => [
            [
              'type' => 'field',
              'key' => 'activity_date_time',
              'label' => 'Activity Date',
              'sortable' => TRUE,
              'format' => 'dateformatshortdate',
            ],
            [
              'type' => 'field',
              'key' => 'subject',
              'label' => 'Subject',
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'activity_type_id:label',
              'label' => 'Activity Type',
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'status_id:label',
              'label' => 'Activity Status',
              'sortable' => TRUE,
              'colors' => [
                [
                  'field' => 'status_id:color',
                ],
              ],
            ],
          ],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
  [
    'name' => 'SavedSearch_Membership_Contracts_SearchDisplay_Membership_Contracts_Table',
    'entity' => 'SearchDisplay',
    'cleanup' => 'unused',
    'update' => 'unmodified',
    'params' => [
      'version' => 4,
      'values' => [
        'name' => 'Membership_Contracts_Table',
        'label' => E::ts('Membership Contracts'),
        'saved_search_id.name' => 'Membership_Contracts',
        'type' => 'table',
        'settings' => [
          'description' => '',
          'sort' => [
            [
              'id',
              'ASC',
            ],
          ],
          'limit' => 50,
          'pager' => [],
          'placeholder' => 5,
          'columns' => [
            [
              'type' => 'field',
              'key' => 'status_id:label',
              'label' => 'Status',
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'join_date',
              'label' => 'Member since',
              'sortable' => TRUE,
              'format' => 'dateformatshortdate',
            ],
            [
              'type' => 'field',
              'key' => 'start_date',
              'label' => 'Start date',
              'sortable' => TRUE,
              'format' => 'dateformatshortdate',
            ],
            [
              'type' => 'field',
              'key' => 'end_date',
              'label' => 'End date',
              'sortable' => TRUE,
              'format' => 'dateformatshortdate',
            ],
            [
              'type' => 'field',
              'key' => 'membership_payment.payment_instrument:label',
              'label' => 'Payment Method',
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'membership_payment.membership_annual',
              'label' => 'Annual Amount',
              'sortable' => TRUE,
            ],
            [
              'type' => 'field',
              'key' => 'Membership_ContributionRecur_membership_recurring_contribution_01.amount',
              'label' => 'Installment Amount',
              'sortable' => TRUE,
            ],
            [
              'label' => 'Related Memberships',
              'rewrite' => 'Related Memberships',
              'alignment' => 'text-center',
              'subsearch' => [
                'filters' => [
                  [
                    'subsearch_field' => 'owner_membership_id',
                    'parent_field' => 'id',
                  ],
                ],
                'subsearch_mode' => 'dropdown',
                'search' => 'Secondary_Memberships_of_Contracts',
                'display' => 'Related_memberships',
              ],
              'type' => 'subsearch',
            ],
            [
              'label' => 'Contract History',
              'rewrite' => 'Contract History',
              'alignment' => 'text-center',
              'subsearch' => [
                'filters' => [
                  [
                    'subsearch_field' => 'contract_activity.contract_id',
                    'parent_field' => 'id',
                  ],
                ],
                'subsearch_mode' => 'dropdown',
                'search' => 'Contract_History',
                'display' => 'Contract_History_Table_1',
              ],
              'type' => 'subsearch',
            ],
            [
              'text' => '',
              'style' => 'default',
              'size' => '',
              'icon' => 'fa-bars',
              'links' => [
                [
                  'entity' => 'Membership',
                  'text' => 'View Membership',
                  'icon' => 'fa-external-link',
                  'target' => 'crm-popup',
                  'action' => 'view',
                  'style' => 'default',
                  'join' => '',
                  'path' => '',
                  'task' => '',
                  'conditions' => [],
                ],
                [
                  'style' => 'info',
                  'text' => 'Update Membership',
                  'icon' => 'fa-pen-to-square',
                  'conditions' => [],
                  'path' => 'civicrm/contract/modify?modify_action=update&id=[id]',
                  'task' => '',
                  'entity' => '',
                  'action' => '',
                  'join' => '',
                  'target' => 'crm-popup',
                ],
                [
                  'style' => 'warning',
                  'text' => 'Pause Membership',
                  'icon' => 'fa-pause',
                  'conditions' => [],
                  'path' => 'civicrm/contract/modify?modify_action=pause&id=[id]',
                  'task' => '',
                  'entity' => '',
                  'action' => '',
                  'join' => '',
                  'target' => 'crm-popup',
                ],
                [
                  'style' => 'danger',
                  'text' => 'End Membership',
                  'icon' => 'fa-ban',
                  'conditions' => [],
                  'path' => 'civicrm/contract/modify?modify_action=cancel&id=[id]',
                  'task' => '',
                  'entity' => '',
                  'action' => '',
                  'join' => '',
                  'target' => 'crm-popup',
                ],
                [
                  'style' => 'warning',
                  'text' => 'Suspend Payment',
                  'icon' => 'fa-external-link',
                  'conditions' => [
                    [
                      'status_id:name',
                      '!=',
                      'PaymentSuspended',
                    ],
                    [
                      'membership_payment.payment_instrument:name',
                      '=',
                      'RCUR',
                    ],
                  ],
                  'path' => 'civicrm/contract/suspend-payment?id=[id]',
                  'task' => '',
                  'entity' => '',
                  'action' => '',
                  'join' => '',
                  'target' => 'crm-popup',
                ],
                [
                  'style' => 'warning',
                  'text' => 'Reinstate Payment',
                  'icon' => 'fa-external-link',
                  'conditions' => [
                    [
                      'status_id:name',
                      '=',
                      'PaymentSuspended',
                    ],
                  ],
                  'path' => 'civicrm/contract/reinstate-payment?id=[IFNULL_owner_membership_id_id]',
                  'task' => '',
                  'entity' => '',
                  'action' => '',
                  'join' => '',
                  'target' => 'crm-popup',
                ],
              ],
              'type' => 'menu',
              'alignment' => 'text-right',
            ],
          ],
          'actions' => FALSE,
          'classes' => [
            'table',
            'table-striped',
          ],
          'cssRules' => [],
          'columnMode' => 'custom',
          'toolbar' => [
            [
              'entity' => '',
              'text' => E::ts('Add Membership'),
              'icon' => 'fa-plus',
              'target' => 'crm-popup',
              'action' => '',
              'style' => 'default',
              'join' => '',
              'path' => 'civicrm/contract/create?cid=[contact_id]',
              'task' => '',
              'conditions' => [],
            ],
          ],
        ],
      ],
      'match' => [
        'name',
      ],
    ],
  ],
];
