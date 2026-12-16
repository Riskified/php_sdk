<?php

/**
 * Copyright 2013-2026 Riskified.com, Inc. or its affiliates. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 * http://www.apache.org/licenses/LICENSE-2.0.html
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */

namespace Riskified\OrderWebhook\Model;

/**
 * Class KycDetails
 * data model of a Know Your Customer (KYC) check
 * The check's timestamp is updated_at. update_at is a deprecated alias of the same value,
 * removed in a future major version (DEV-149310 phase 2).
 * @package Riskified\OrderWebhook\Model
 */
class KycDetails extends AbstractModel {
    protected $_fields = array(
        'vendor_name' => 'string optional',
        'updated_at' => 'date optional',
        // @deprecated use updated_at, an alias of the same value. update_at will be removed in a
        // future major version (DEV-149310 phase 2)
        'update_at' => 'date optional',
        'kyc_verified' => 'boolean optional',
        'kyc_type' => 'string optional'
    );

    /**
     * The KYC timestamp: updated_at, and its deprecated alias update_at, hold one value.
     * While both names are supported, a set timestamp is sent under both keys.
     * @param string $key Property to set
     * @param mixed $value New value of property to set
     * @throws \Exception If $key is invalid
     */
    public function __set($key, $value) {
        if ($key === 'updated_at' || $key === 'update_at') {
            parent::__set('updated_at', $value);
            parent::__set('update_at', $value);
            return;
        }
        parent::__set($key, $value);
    }

    /**
     * Reading update_at returns updated_at, whichever name it was set with.
     * @param string $key Property to get
     * @return mixed Value of the property
     * @throws \Exception If $key is invalid
     */
    public function __get($key) {
        return parent::__get($key === 'update_at' ? 'updated_at' : $key);
    }
}
