<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string|null $white_digit
 * @property string|null $text
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFiveSection whereWhiteDigit($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBlockFiveSection {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string|null $complex_name
 * @property string|null $yellow_digit
 * @property string|null $text_up
 * @property string|null $text_down
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereComplexName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereTextDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereTextUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockFourSection whereYellowDigit($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBlockFourSection {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string|null $label_text
 * @property string|null $text_up
 * @property string|null $text_down
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection whereLabelText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection whereTextDown($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection whereTextUp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockSixthSection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBlockSixthSection {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string|null $text
 * @property string $author
 * @property string $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection whereAuthor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockThirdSection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBlockThirdSection {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $title
 * @property string $description
 * @property array<array-key, mixed> $advantages
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection whereAdvantages($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|BlockTwoSection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperBlockTwoSection {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $developments
 * @property int|null $unit_count
 * @property string|null $building_status
 * @property string|null $short_name
 * @property string|null $menu_description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $total_object_area
 * @property string|null $total_site_area
 * @property string|null $units_available
 * @property string|null $expected_roi
 * @property string|null $price_range
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Construction> $constructions
 * @property-read int|null $constructions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ComplexContent> $content
 * @property-read int|null $content_count
 * @property-read \App\Models\ComplexLocation|null $location
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereBuildingStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereDevelopments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereExpectedRoi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereMenuDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex wherePriceRange($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereShortName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereTotalObjectArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereTotalSiteArea($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereUnitCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereUnitsAvailable($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Complex whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperComplex {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $text
 * @property int $complex_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Complex $complex
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent whereComplexId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent whereText($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexContent whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperComplexContent {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property int $complex_id
 * @property string $title
 * @property string $description
 * @property string $map_embed_url
 * @property string $area_name
 * @property array<array-key, mixed> $features
 * @property string|null $large_image_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Complex $complex
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereAreaName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereComplexId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereFeatures($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereLargeImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereMapEmbedUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ComplexLocation whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperComplexLocation {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $type
 * @property string|null $unit_price
 * @property string|null $space
 * @property string|null $land_lease_term
 * @property string|null $monthly_roi
 * @property string|null $average_monthly_income
 * @property string|null $average_annual_income
 * @property int $complex_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Complex $complex
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereAverageAnnualIncome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereAverageMonthlyIncome($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereComplexId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereLandLeaseTerm($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereMonthlyRoi($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereSpace($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereUnitPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Construction whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperConstruction {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property string $email
 * @property string|null $message
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactForm whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperContactForm {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $title
 * @property string $adv_item_1
 * @property string $adv_item_2
 * @property string $adv_item_3
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereAdvItem1($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereAdvItem2($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereAdvItem3($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|MainHeadSection whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperMainHeadSection {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $title
 * @property string $content
 * @property string|null $image
 * @property string|null $social_image
 * @property string|null $avtor
 * @property int $post_category_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\PostCategory $category
 * @property \Illuminate\Database\Eloquent\Collection<int, \Spatie\Tags\Tag> $tags
 * @property-read int|null $tags_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereAvtor($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post wherePostCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereSocialImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post withAllTags(\ArrayAccess|\Spatie\Tags\Tag|array|string $tags, ?string $type = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post withAllTagsOfAnyType($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post withAnyTags(\ArrayAccess|\Spatie\Tags\Tag|array|string $tags, ?string $type = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post withAnyTagsOfAnyType($tags)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post withAnyTagsOfType(array|string $type)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Post withoutTags(\ArrayAccess|\Spatie\Tags\Tag|array|string $tags, ?string $type = null)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPost {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Post> $posts
 * @property-read int|null $posts_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PostCategory whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperPostCategory {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $phone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|QuizContactForm whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperQuizContactForm {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $email
 * @property string|null $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Subscriber whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperSubscriber {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $position
 * @property string $description
 * @property string $type
 * @property int $sort_order
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Spatie\MediaLibrary\MediaCollections\Models\Collections\MediaCollection<int, \Spatie\MediaLibrary\MediaCollections\Models\Media> $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team ofType($type)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team ordered()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Team whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperTeam {}
}

namespace App\Models{
/**
 * 
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, $guard = null)
 * @mixin \Eloquent
 */
	#[\AllowDynamicProperties]
	class IdeHelperUser {}
}

