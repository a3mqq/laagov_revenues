<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models\Hr{
/**
 * App\Models\Hr\Branch
 *
 * @property int $id
 * @property string $name
 * @property string|null $map
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Branch newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Branch newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Branch query()
 * @method static \Illuminate\Database\Eloquent\Builder|Branch whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Branch whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Branch whereMap($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Branch whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Branch whereUpdatedAt($value)
 */
	class Branch extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\Certification
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Certification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Certification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Certification query()
 * @method static \Illuminate\Database\Eloquent\Builder|Certification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certification whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Certification whereUpdatedAt($value)
 */
	class Certification extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\ContractType
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType query()
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ContractType whereUpdatedAt($value)
 */
	class ContractType extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\CostCenter
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter query()
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CostCenter whereUpdatedAt($value)
 */
	class CostCenter extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\Department
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Department newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Department newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Department query()
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Department whereUpdatedAt($value)
 */
	class Department extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\Division
 *
 * @property int $id
 * @property string $title
 * @property int $department_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Hr\Department $department
 * @method static \Illuminate\Database\Eloquent\Builder|Division newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Division newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Division query()
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereDepartmentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Division whereUpdatedAt($value)
 */
	class Division extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\EmployeeStatus
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|EmployeeStatus whereUpdatedAt($value)
 */
	class EmployeeStatus extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\JobDescription
 *
 * @property int $id
 * @property string $admin_division
 * @property string $job_title
 * @property string $job_code
 * @property int $target_rank_id
 * @property string $min_salary
 * @property string $max_salary
 * @property string $general_description
 * @property string $tasks
 * @property string $job_requirement
 * @property string $qualification
 * @property string $practical_experience
 * @property int $user_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription query()
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereAdminDivision($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereGeneralDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereJobCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereJobRequirement($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereJobTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereMaxSalary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereMinSalary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription wherePracticalExperience($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereQualification($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereTargetRankId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereTasks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobDescription whereUserId($value)
 */
	class JobDescription extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\JobSpecialization
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization query()
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JobSpecialization whereUpdatedAt($value)
 */
	class JobSpecialization extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\News
 *
 * @property int $id
 * @property string $title
 * @property string $text
 * @property int $user_id
 * @property int $published
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|News newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|News newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|News query()
 * @method static \Illuminate\Database\Eloquent\Builder|News whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News wherePublished($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|News whereUserId($value)
 */
	class News extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\Policy
 *
 * @property int $id
 * @property string $policy
 * @property string $categoriy
 * @property string $text
 * @property int $published
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Policy newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Policy newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Policy query()
 * @method static \Illuminate\Database\Eloquent\Builder|Policy whereCategoriy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Policy whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Policy whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Policy wherePolicy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Policy wherePublished($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Policy whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Policy whereUpdatedAt($value)
 */
	class Policy extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\ProcedureCategory
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProcedureCategory whereUpdatedAt($value)
 */
	class ProcedureCategory extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\RecommendationsCategorie
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie query()
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|RecommendationsCategorie whereUpdatedAt($value)
 */
	class RecommendationsCategorie extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\ShiftHour
 *
 * @property int $id
 * @property string $title
 * @property string $start_time
 * @property string $end_time
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour query()
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour whereEndTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour whereStartTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ShiftHour whereUpdatedAt($value)
 */
	class ShiftHour extends \Eloquent {}
}

namespace App\Models\Hr{
/**
 * App\Models\Hr\WorkGroup
 *
 * @property int $id
 * @property string $title
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup query()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WorkGroup whereUpdatedAt($value)
 */
	class WorkGroup extends \Eloquent {}
}

