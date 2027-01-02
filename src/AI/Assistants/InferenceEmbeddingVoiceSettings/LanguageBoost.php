<?php

declare(strict_types=1);

namespace Telnyx\AI\Assistants\InferenceEmbeddingVoiceSettings;

/**
 * Language hint for speech synthesis. Default is null (no hint). Set to `auto` for automatic language detection. Used by Telnyx Ultra (`Telnyx.Ultra.*`), Telnyx Qwen3TTS (`Telnyx.Qwen3TTS.*`) and MiniMax (`Minimax.*`) voices. The accepted values depend on the voice, and a value the voice does not support is rejected with a `400`. Telnyx Ultra accepts every listed value except `Afrikaans`, `Catalan`, `Chinese,Yue`, `Filipino`, `Nynorsk`, `Persian` and `Slovenian`; `Georgian`, `Kannada`, `Malayalam` and `Tagalog` are accepted only for Telnyx Ultra. Telnyx Qwen3TTS accepts `auto`, `Chinese`, `English`, `French`, `German`, `Italian`, `Japanese`, `Korean`, `Portuguese`, `Russian` and `Spanish`. MiniMax accepts the plain language names except `Bengali`, `Georgian`, `Gujarati`, `Kannada`, `Malayalam`, `Marathi`, `Māori`, `Punjabi`, `Tagalog` and `Telugu`. For any other voice, the API accepts every plain language name except the four that are Telnyx Ultra only; whether the hint has an effect depends on the voice provider. The regional locales in this list are accepted only by Telnyx Ultra voices; other voices reject them with a `400`. Supports dynamic variable templates like `{{caller_language}}`, resolved from the assistant's dynamic variables at fetch time.
 *
 * Only Telnyx Ultra voices additionally accept regional locales in `<base>-<REGION>` form (`es-MX`, `en-GB`, `pt-BR`, …) — the regional locales Cartesia's Sonic 3 synthesis supports, used to select an accent where the voice offers one. A regional value is matched case-insensitively and with underscores normalized (`ES-mx` and `es_mx` both save as `es-MX`); a value that is not a supported locale is rejected with a `400`. This list mirrors the accepted regional locales; the plain names above stay accepted.
 */
enum LanguageBoost: string
{
    case AUTO = 'auto';

    case CHINESE = 'Chinese';

    case CHINESE_YUE = 'Chinese,Yue';

    case ENGLISH = 'English';

    case ARABIC = 'Arabic';

    case RUSSIAN = 'Russian';

    case SPANISH = 'Spanish';

    case FRENCH = 'French';

    case PORTUGUESE = 'Portuguese';

    case GERMAN = 'German';

    case TURKISH = 'Turkish';

    case DUTCH = 'Dutch';

    case UKRAINIAN = 'Ukrainian';

    case VIETNAMESE = 'Vietnamese';

    case INDONESIAN = 'Indonesian';

    case JAPANESE = 'Japanese';

    case ITALIAN = 'Italian';

    case KOREAN = 'Korean';

    case THAI = 'Thai';

    case POLISH = 'Polish';

    case ROMANIAN = 'Romanian';

    case GREEK = 'Greek';

    case CZECH = 'Czech';

    case FINNISH = 'Finnish';

    case HINDI = 'Hindi';

    case BULGARIAN = 'Bulgarian';

    case DANISH = 'Danish';

    case HEBREW = 'Hebrew';

    case MALAY = 'Malay';

    case PERSIAN = 'Persian';

    case SLOVAK = 'Slovak';

    case SWEDISH = 'Swedish';

    case CROATIAN = 'Croatian';

    case FILIPINO = 'Filipino';

    case HUNGARIAN = 'Hungarian';

    case NORWEGIAN = 'Norwegian';

    case SLOVENIAN = 'Slovenian';

    case CATALAN = 'Catalan';

    case NYNORSK = 'Nynorsk';

    case TAMIL = 'Tamil';

    case AFRIKAANS = 'Afrikaans';

    case BENGALI = 'Bengali';

    case GEORGIAN = 'Georgian';

    case GUJARATI = 'Gujarati';

    case KANNADA = 'Kannada';

    case MALAYALAM = 'Malayalam';

    case MARATHI = 'Marathi';

    case M_ORI = 'Māori';

    case PUNJABI = 'Punjabi';

    case TAGALOG = 'Tagalog';

    case TELUGU = 'Telugu';

    case BG_BG = 'bg-BG';

    case BN_IN = 'bn-IN';

    case CS_CZ = 'cs-CZ';

    case DA_DK = 'da-DK';

    case DE_DE = 'de-DE';

    case EL_GR = 'el-GR';

    case EN_AU = 'en-AU';

    case EN_CA = 'en-CA';

    case EN_GB = 'en-GB';

    case EN_IE = 'en-IE';

    case EN_IN = 'en-IN';

    case EN_NZ = 'en-NZ';

    case EN_SG = 'en-SG';

    case EN_US = 'en-US';

    case EN_ZA = 'en-ZA';

    case ES_ES = 'es-ES';

    case ES_MX = 'es-MX';

    case ES_US = 'es-US';

    case FI_FI = 'fi-FI';

    case FR_CA = 'fr-CA';

    case FR_FR = 'fr-FR';

    case GU_IN = 'gu-IN';

    case HE_IL = 'he-IL';

    case HI_IN = 'hi-IN';

    case HR_HR = 'hr-HR';

    case HU_HU = 'hu-HU';

    case ID_ID = 'id-ID';

    case IT_IT = 'it-IT';

    case JA_JP = 'ja-JP';

    case KA_GE = 'ka-GE';

    case KN_IN = 'kn-IN';

    case KO_KR = 'ko-KR';

    case ML_IN = 'ml-IN';

    case MR_IN = 'mr-IN';

    case MS_MY = 'ms-MY';

    case NL_BE = 'nl-BE';

    case NL_NL = 'nl-NL';

    case NO_NO = 'no-NO';

    case OR_IN = 'or-IN';

    case PA_IN = 'pa-IN';

    case PL_PL = 'pl-PL';

    case PT_BR = 'pt-BR';

    case PT_PT = 'pt-PT';

    case RO_RO = 'ro-RO';

    case RU_RU = 'ru-RU';

    case SK_SK = 'sk-SK';

    case SV_SE = 'sv-SE';

    case TA_IN = 'ta-IN';

    case TE_IN = 'te-IN';

    case TH_TH = 'th-TH';

    case TL_PH = 'tl-PH';

    case TR_TR = 'tr-TR';

    case UK_UA = 'uk-UA';

    case UR_IN = 'ur-IN';

    case VI_VN = 'vi-VN';

    case ZH_CN = 'zh-CN';
}
