<script setup>
import { ref, computed, watch, nextTick } from 'vue'
import { useAuthStore } from '@/stores/auth'

const props = defineProps({
  show: { type: Boolean, default: false },
  user: { type: Object, default: () => ({}) },
  goal: { type: Object, default: () => ({}) },
  momentum: { type: Object, default: () => ({}) },
  streak: { type: Number, default: 0 },
})

const emit = defineEmits(['close'])
const auth = useAuthStore()
const canvasRef = ref(null)
const isRendering = ref(false)
const canNativeShare = computed(() => typeof navigator !== 'undefined' && typeof navigator.share === 'function')

const userInitials = computed(() => {
  const name = (props.user?.name || 'User').trim()
  const parts = name.split(/\s+/).filter(Boolean)
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase()
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
})

const shareCaption = computed(() => {
  const goalTitle = props.goal?.title || 'my goal'
  const score = Math.round(props.momentum?.score ?? 0)
  const streakText = props.streak > 0 ? ` | 🔥 ${props.streak}-day streak` : ''
  return `🏆 Goal Achieved: "${goalTitle}"\n\nGoal Score: ${score}/100${streakText}\n\nHaving my Future Self hold me accountable every day made all the difference. If you're working toward something big, meet your future self at https://futureself.in ✨\n\n#FutureSelf #GoalAchieved #PersonalGrowth #Accountability`
})

function drawRoundedRect(ctx, x, y, width, height, radius) {
  ctx.beginPath()
  ctx.moveTo(x + radius, y)
  ctx.lineTo(x + width - radius, y)
  ctx.quadraticCurveTo(x + width, y, x + width, y + radius)
  ctx.lineTo(x + width, y + height - radius)
  ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height)
  ctx.lineTo(x + radius, y + height)
  ctx.quadraticCurveTo(x, y + height, x, y + height - radius)
  ctx.lineTo(x, y + radius)
  ctx.quadraticCurveTo(x, y, x + radius, y)
  ctx.closePath()
}

function wrapText(ctx, text, maxWidth, maxLines = 2) {
  const words = (text || '').split(/\s+/)
  const lines = []
  let currentLine = ''

  for (const word of words) {
    const testLine = currentLine ? `${currentLine} ${word}` : word
    if (ctx.measureText(testLine).width <= maxWidth) {
      currentLine = testLine
    } else {
      if (currentLine) lines.push(currentLine)
      currentLine = word
      if (lines.length === maxLines - 1) break
    }
  }
  if (currentLine && lines.length < maxLines) {
    lines.push(currentLine)
  }

  const joined = lines.join(' ')
  if (joined.length < (text || '').trim().length && lines.length > 0) {
    let last = lines[lines.length - 1]
    while (ctx.measureText(`${last}...`).width > maxWidth && last.length > 0) {
      last = last.slice(0, -1)
    }
    lines[lines.length - 1] = `${last}...`
  }

  return lines
}

function loadImage(src) {
  return new Promise((resolve) => {
    if (!src) {
      resolve(null)
      return
    }
    const img = new Image()
    img.crossOrigin = 'anonymous'
    img.onload = () => resolve(img)
    img.onerror = () => resolve(null)
    img.src = src
  })
}

function drawSparkle(ctx, x, y, size, color) {
  ctx.save()
  ctx.fillStyle = color
  ctx.beginPath()
  ctx.moveTo(x, y - size)
  ctx.quadraticCurveTo(x, y, x + size, y)
  ctx.quadraticCurveTo(x, y, x, y + size)
  ctx.quadraticCurveTo(x, y, x - size, y)
  ctx.quadraticCurveTo(x, y, x, y - size)
  ctx.closePath()
  ctx.fill()
  ctx.restore()
}

async function renderPoster() {
  const canvas = canvasRef.value
  if (!canvas) return
  isRendering.value = true

  const W = 1200
  const H = 630
  canvas.width = W
  canvas.height = H
  const ctx = canvas.getContext('2d')

  // 1. Rich cosmic background gradient
  const bgGrad = ctx.createLinearGradient(0, 0, W, H)
  bgGrad.addColorStop(0, '#070412')
  bgGrad.addColorStop(0.45, '#130b2e')
  bgGrad.addColorStop(1, '#08172e')
  ctx.fillStyle = bgGrad
  ctx.fillRect(0, 0, W, H)

  // Subtle geometric dot grid
  ctx.fillStyle = 'rgba(255, 255, 255, 0.035)'
  for (let gx = 40; gx < W; gx += 36) {
    for (let gy = 40; gy < H; gy += 36) {
      ctx.beginPath()
      ctx.arc(gx, gy, 1.1, 0, Math.PI * 2)
      ctx.fill()
    }
  }

  // Ambient nebula glows
  const glowViolet = ctx.createRadialGradient(180, 90, 20, 180, 90, 460)
  glowViolet.addColorStop(0, 'rgba(124, 58, 237, 0.34)')
  glowViolet.addColorStop(1, 'rgba(124, 58, 237, 0)')
  ctx.fillStyle = glowViolet
  ctx.fillRect(0, 0, W, H)

  const glowGold = ctx.createRadialGradient(1040, 140, 20, 1040, 140, 360)
  glowGold.addColorStop(0, 'rgba(251, 191, 36, 0.22)')
  glowGold.addColorStop(1, 'rgba(251, 191, 36, 0)')
  ctx.fillStyle = glowGold
  ctx.fillRect(0, 0, W, H)

  const glowEmerald = ctx.createRadialGradient(950, 560, 20, 950, 560, 380)
  glowEmerald.addColorStop(0, 'rgba(16, 185, 129, 0.2)')
  glowEmerald.addColorStop(1, 'rgba(16, 185, 129, 0)')
  ctx.fillStyle = glowEmerald
  ctx.fillRect(0, 0, W, H)

  // 2. Main Glassmorphic Certificate Frame with Gold-to-Violet Border
  drawRoundedRect(ctx, 26, 26, W - 52, H - 52, 28)
  const cardBg = ctx.createLinearGradient(26, 26, W - 26, H - 26)
  cardBg.addColorStop(0, 'rgba(255, 255, 255, 0.055)')
  cardBg.addColorStop(1, 'rgba(255, 255, 255, 0.02)')
  ctx.fillStyle = cardBg
  ctx.fill()

  const borderGrad = ctx.createLinearGradient(26, 26, W - 26, H - 26)
  borderGrad.addColorStop(0, 'rgba(251, 191, 36, 0.65)')
  borderGrad.addColorStop(0.5, 'rgba(167, 139, 250, 0.45)')
  borderGrad.addColorStop(1, 'rgba(52, 211, 153, 0.55)')
  ctx.lineWidth = 2
  ctx.strokeStyle = borderGrad
  ctx.stroke()

  // Subtle decorative sparkles
  drawSparkle(ctx, 1126, 86, 9, 'rgba(253, 224, 71, 0.65)')
  drawSparkle(ctx, 1094, 118, 5, 'rgba(167, 139, 250, 0.6)')
  drawSparkle(ctx, 78, 530, 6, 'rgba(52, 211, 153, 0.45)')

  // 3. Top Header: Real FutureSelf BrandLogo + Solid Goal Achieved Badge
  const logoX = 62
  const logoY = 54
  const logoSize = 48
  drawRoundedRect(ctx, logoX, logoY, logoSize, logoSize, 13)
  ctx.fillStyle = '#3b1d7a'
  ctx.fill()
  ctx.lineWidth = 1.25
  ctx.strokeStyle = 'rgba(196, 181, 253, 0.45)'
  ctx.stroke()

  // Draw BrandLogo vector mark (scaled from 64x64 viewBox into 40x40 centered inside 48x48)
  ctx.save()
  ctx.translate(logoX + 4, logoY + 4)
  const s = 40 / 64
  ctx.scale(s, s)

  // Present Self (violet)
  ctx.fillStyle = 'rgba(221, 214, 254, 0.78)'
  ctx.beginPath()
  ctx.arc(21, 23.5, 5.5, 0, Math.PI * 2)
  ctx.fill()
  ctx.beginPath()
  ctx.moveTo(11, 44.5)
  ctx.bezierCurveTo(11, 36, 15.4, 31.8, 21, 31.8)
  ctx.bezierCurveTo(26.6, 31.8, 31, 36, 31, 44.5)
  ctx.closePath()
  ctx.fill()

  // Future Self (warm gold-white)
  const fGrad = ctx.createLinearGradient(30, 10, 52, 46)
  fGrad.addColorStop(0, '#ffffff')
  fGrad.addColorStop(0.5, '#fef08a')
  fGrad.addColorStop(1, '#f59e0b')
  ctx.fillStyle = fGrad
  ctx.beginPath()
  ctx.arc(40.5, 16.5, 6.5, 0, Math.PI * 2)
  ctx.fill()
  ctx.beginPath()
  ctx.moveTo(27.5, 41.5)
  ctx.bezierCurveTo(27.5, 31, 33.2, 26, 40.5, 26)
  ctx.bezierCurveTo(47.8, 26, 53.5, 31, 53.5, 41.5)
  ctx.closePath()
  ctx.fill()

  // Rising Horizon Arc
  ctx.strokeStyle = '#fbbf24'
  ctx.lineWidth = 3
  ctx.lineCap = 'round'
  ctx.beginPath()
  ctx.moveTo(10, 50.5)
  ctx.quadraticCurveTo(32, 48.5, 54, 44)
  ctx.stroke()
  ctx.restore()

  ctx.textAlign = 'left'
  ctx.textBaseline = 'middle'
  ctx.fillStyle = '#ffffff'
  ctx.font = '800 24px Inter, system-ui, sans-serif'
  ctx.fillText('FutureSelf', 122, 79)

  // Solid Goal Achieved Badge (no gradient)
  const badgeW = 236
  const badgeH = 42
  const badgeX = W - 62 - badgeW
  const badgeY = 57
  drawRoundedRect(ctx, badgeX, badgeY, badgeW, badgeH, 21)
  ctx.fillStyle = '#0d2e26'
  ctx.fill()
  ctx.lineWidth = 1.5
  ctx.strokeStyle = '#34d399'
  ctx.stroke()

  ctx.textAlign = 'center'
  ctx.fillStyle = '#ecfdf5'
  ctx.font = '800 14px Inter, system-ui, sans-serif'
  ctx.fillText('🏆   GOAL ACHIEVED', badgeX + badgeW / 2, badgeY + badgeH / 2 + 1)

  // 4. User Profile Row
  const avatarX = 62
  const avatarY = 132
  const avatarSize = 84
  const avatarImg = await loadImage(props.user?.profile_image)

  // Outer glowing avatar ring
  ctx.save()
  ctx.beginPath()
  ctx.arc(avatarX + avatarSize / 2, avatarY + avatarSize / 2, avatarSize / 2 + 5, 0, Math.PI * 2)
  const ringGrad = ctx.createLinearGradient(avatarX, avatarY, avatarX + avatarSize, avatarY + avatarSize)
  ringGrad.addColorStop(0, '#fbbf24')
  ringGrad.addColorStop(0.5, '#a78bfa')
  ringGrad.addColorStop(1, '#34d399')
  ctx.fillStyle = ringGrad
  ctx.fill()
  ctx.restore()

  ctx.save()
  ctx.beginPath()
  ctx.arc(avatarX + avatarSize / 2, avatarY + avatarSize / 2, avatarSize / 2, 0, Math.PI * 2)
  ctx.clip()
  if (avatarImg) {
    ctx.drawImage(avatarImg, avatarX, avatarY, avatarSize, avatarSize)
  } else {
    const initGrad = ctx.createLinearGradient(avatarX, avatarY, avatarX + avatarSize, avatarY + avatarSize)
    initGrad.addColorStop(0, '#6d28d9')
    initGrad.addColorStop(1, '#312e81')
    ctx.fillStyle = initGrad
    ctx.fillRect(avatarX, avatarY, avatarSize, avatarSize)
    ctx.fillStyle = '#ffffff'
    ctx.textAlign = 'center'
    ctx.textBaseline = 'middle'
    ctx.font = '800 30px Inter, system-ui, sans-serif'
    ctx.fillText(userInitials.value, avatarX + avatarSize / 2, avatarY + avatarSize / 2 + 1)
  }
  ctx.restore()

  // User Name & Meta
  ctx.textAlign = 'left'
  ctx.textBaseline = 'alphabetic'
  ctx.fillStyle = '#ffffff'
  ctx.font = '800 28px Inter, system-ui, sans-serif'
  ctx.fillText(props.user?.name || 'FutureSelf Achiever', avatarX + avatarSize + 24, avatarY + 36)

  const achievedDate = new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
  const metaParts = [props.goal?.category, props.goal?.timeframe === 'short-term' ? 'Short-term' : 'Long-term', achievedDate].filter(Boolean)
  ctx.fillStyle = 'rgba(203, 213, 225, 0.85)'
  ctx.font = '600 16px Inter, system-ui, sans-serif'
  ctx.fillText(metaParts.join('  •  '), avatarX + avatarSize + 24, avatarY + 66)

  // 5. Goal Headline with Accent Bar
  const goalLines = wrapText(ctx, props.goal?.title || 'Achieved My Goal', W - 156, 2)
  const goalStartY = 258
  const goalBlockH = goalLines.length > 1 ? 94 : 52

  // Left vertical gradient bar
  drawRoundedRect(ctx, 62, goalStartY - 6, 5, goalBlockH, 3)
  const barGrad = ctx.createLinearGradient(62, goalStartY, 62, goalStartY + goalBlockH)
  barGrad.addColorStop(0, '#fbbf24')
  barGrad.addColorStop(1, '#a78bfa')
  ctx.fillStyle = barGrad
  ctx.fill()

  ctx.fillStyle = '#c4b5fd'
  ctx.font = '700 12px Inter, system-ui, sans-serif'
  ctx.fillText('MILESTONE ACCOMPLISHED', 82, goalStartY + 8)

  ctx.fillStyle = '#ffffff'
  ctx.font = '800 38px Inter, system-ui, sans-serif'
  goalLines.forEach((line, idx) => {
    ctx.fillText(line, 82, goalStartY + 46 + idx * 46)
  })

  // 6. Three Glassmorphic Stat Cards
  const statsY = goalLines.length > 1 ? 392 : 368
  const cardGap = 22
  const cardW = (W - 124 - cardGap * 2) / 3
  const cardH = 110

  const scoreVal = Math.round(props.momentum?.score ?? 0)
  const missionsVal = props.momentum?.missions_completed ?? 0
  const stats = [
    { label: 'GOAL TRACKING SCORE', value: `${scoreVal} / 100`, accent: '#34d399', border: 'rgba(52, 211, 153, 0.35)' },
    { label: 'DAILY STREAK', value: `🔥 ${props.streak} Day${props.streak === 1 ? '' : 's'}`, accent: '#fbbf24', border: 'rgba(251, 191, 36, 0.35)' },
    { label: 'MISSIONS COMPLETED', value: `⚡ ${missionsVal}`, accent: '#a78bfa', border: 'rgba(167, 139, 250, 0.35)' },
  ]

  stats.forEach((stat, idx) => {
    const sx = 62 + idx * (cardW + cardGap)
    drawRoundedRect(ctx, sx, statsY, cardW, cardH, 18)
    ctx.fillStyle = 'rgba(15, 10, 32, 0.68)'
    ctx.fill()
    ctx.lineWidth = 1.25
    ctx.strokeStyle = stat.border
    ctx.stroke()

    // Top accent bar inside stat card
    drawRoundedRect(ctx, sx + 22, statsY + 14, 34, 3, 2)
    ctx.fillStyle = stat.accent
    ctx.fill()

    ctx.textAlign = 'left'
    ctx.textBaseline = 'alphabetic'
    ctx.fillStyle = 'rgba(203, 213, 225, 0.72)'
    ctx.font = '700 12px Inter, system-ui, sans-serif'
    ctx.fillText(stat.label, sx + 22, statsY + 42)

    ctx.fillStyle = '#ffffff'
    ctx.font = '800 32px Inter, system-ui, sans-serif'
    ctx.fillText(stat.value, sx + 22, statsY + 84)
  })

  // 7. Marketing Footer
  const footerY = H - 82
  ctx.beginPath()
  ctx.moveTo(62, footerY - 22)
  ctx.lineTo(W - 62, footerY - 22)
  ctx.strokeStyle = 'rgba(255, 255, 255, 0.1)'
  ctx.lineWidth = 1
  ctx.stroke()

  ctx.textAlign = 'left'
  ctx.textBaseline = 'middle'
  ctx.fillStyle = '#f8fafc'
  ctx.font = '700 18px Inter, system-ui, sans-serif'
  ctx.fillText('Your future self is waiting.', 62, footerY + 2)

  ctx.fillStyle = 'rgba(203, 213, 225, 0.72)'
  ctx.font = '500 14px Inter, system-ui, sans-serif'
  ctx.fillText('Turn daily intentions into real-world milestones.', 62, footerY + 24)

  // High-contrast Join CTA Pill
  const ctaW = 310
  const ctaH = 44
  const ctaX = W - 62 - ctaW
  const ctaY = footerY - 8
  drawRoundedRect(ctx, ctaX, ctaY, ctaW, ctaH, 22)
  const ctaGrad = ctx.createLinearGradient(ctaX, ctaY, ctaX + ctaW, ctaY)
  ctaGrad.addColorStop(0, '#fbbf24')
  ctaGrad.addColorStop(1, '#f59e0b')
  ctx.fillStyle = ctaGrad
  ctx.fill()

  ctx.textAlign = 'center'
  ctx.fillStyle = '#140c24'
  ctx.font = '800 15px Inter, system-ui, sans-serif'
  ctx.fillText('Join free at futureself.in →', ctaX + ctaW / 2, ctaY + ctaH / 2 + 1)

  isRendering.value = false
}

watch(
  () => [props.show, props.goal?.title, props.momentum?.score, props.streak, props.user?.profile_image],
  async ([isOpen]) => {
    if (isOpen) {
      await nextTick()
      await renderPoster()
    }
  },
  { immediate: true }
)

function getCanvasBlob() {
  const canvas = canvasRef.value
  if (!canvas) return Promise.resolve(null)
  return new Promise((resolve) => canvas.toBlob(resolve, 'image/png'))
}

function downloadPoster() {
  const canvas = canvasRef.value
  if (!canvas) return
  const slug = (props.goal?.title || 'goal').toLowerCase().replace(/[^a-z0-9]+/g, '-').slice(0, 32)
  const link = document.createElement('a')
  link.download = `futureself-achievement-${slug}.png`
  link.href = canvas.toDataURL('image/png')
  link.click()
  auth.toastMessage('Achievement poster downloaded!', 'success')
}

async function copyPosterImage() {
  const blob = await getCanvasBlob()
  if (!blob) return false
  try {
    if (typeof ClipboardItem !== 'undefined' && navigator.clipboard?.write) {
      await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })])
      auth.toastMessage('Poster image copied! Press Ctrl+V in LinkedIn or anywhere to paste.', 'success')
      return true
    }
  } catch {
    // Fallback below
  }
  downloadPoster()
  return false
}

async function copyCaption() {
  try {
    await navigator.clipboard.writeText(shareCaption.value)
    auth.toastMessage('Share caption copied to clipboard!', 'success')
  } catch {
    auth.toastMessage('Unable to copy caption automatically.', 'error')
  }
}

async function shareOnLinkedIn() {
  const blob = await getCanvasBlob()
  let copiedImage = false

  if (blob && typeof ClipboardItem !== 'undefined' && navigator.clipboard?.write) {
    try {
      await navigator.clipboard.write([new ClipboardItem({ 'image/png': blob })])
      copiedImage = true
    } catch {
      copiedImage = false
    }
  }

  if (!copiedImage) {
    downloadPoster()
    auth.toastMessage('Poster downloaded! Attach it in the LinkedIn post composer.', 'info')
  } else {
    auth.toastMessage('Poster image copied! Press Ctrl+V in the LinkedIn post box to attach it.', 'info')
  }

  const text = encodeURIComponent(shareCaption.value)
  window.open(`https://www.linkedin.com/feed/?shareActive=true&text=${text}`, '_blank', 'noopener,noreferrer')
}

async function shareNative() {
  const blob = await getCanvasBlob()
  if (!navigator.share) return

  try {
    const file = blob ? new File([blob], 'futureself-achievement.png', { type: 'image/png' }) : null
    if (file && navigator.canShare && navigator.canShare({ files: [file] })) {
      await navigator.share({
        title: `Goal Achieved: ${props.goal?.title || ''}`,
        text: shareCaption.value,
        files: [file],
      })
    } else {
      await navigator.share({
        title: `Goal Achieved: ${props.goal?.title || ''}`,
        text: shareCaption.value,
        url: 'https://futureself.in',
      })
    }
  } catch (err) {
    if (err?.name !== 'AbortError') {
      auth.toastMessage('Unable to open share sheet.', 'error')
    }
  }
}
</script>

<template>
  <Teleport to="body">
    <Transition name="modal-fade">
      <div v-if="show" class="poster-modal-overlay" @click.self="emit('close')">
        <div class="poster-modal-card">
          <div class="poster-modal-header">
            <div>
              <span class="poster-badge">ACHIEVEMENT POSTER</span>
              <h3 class="poster-modal-title">Share Your Milestone 🏆</h3>
            </div>
            <button type="button" class="poster-close-btn" @click="emit('close')" aria-label="Close">✕</button>
          </div>

          <div class="poster-canvas-wrap">
            <canvas ref="canvasRef" class="poster-canvas"></canvas>
          </div>

          <p class="poster-share-hint">
            Clicking <strong>Share on LinkedIn</strong> opens LinkedIn with your caption pre-filled and copies this poster image — just press <strong>Ctrl+V</strong> (or attach the PNG) to post the card.
          </p>

          <div class="poster-actions">
            <button type="button" class="btn-poster-download" @click="downloadPoster" id="btn-download-poster">
              ⬇ Download PNG
            </button>
            <button type="button" class="btn-poster-copy" @click="copyPosterImage" id="btn-copy-poster-image">
              🖼 Copy Image
            </button>
            <button type="button" class="btn-poster-copy" @click="copyCaption" id="btn-copy-caption">
              📋 Copy Caption
            </button>
            <button type="button" class="btn-poster-linkedin" @click="shareOnLinkedIn" id="btn-share-linkedin">
              in Share on LinkedIn
            </button>
            <button v-if="canNativeShare" type="button" class="btn-poster-copy" @click="shareNative" id="btn-share-native">
              ↗ Share
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<style scoped>
.poster-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 1200;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: rgba(6, 4, 15, 0.82);
  backdrop-filter: blur(10px);
}

.poster-modal-card {
  width: 100%;
  max-width: 800px;
  background: #130d26;
  border: 1px solid rgba(167, 139, 250, 0.28);
  border-radius: 22px;
  padding: 24px;
  box-shadow: 0 28px 70px rgba(0, 0, 0, 0.7);
}

.poster-modal-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 16px;
}

.poster-badge {
  display: inline-block;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: 0.12em;
  color: #fbbf24;
  text-transform: uppercase;
  margin-bottom: 4px;
}

.poster-modal-title {
  margin: 0;
  font-size: 20px;
  font-weight: 800;
  color: #ffffff;
}

.poster-close-btn {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.14);
  color: rgba(255, 255, 255, 0.8);
  cursor: pointer;
  font-size: 14px;
  transition: all 0.2s ease;
}

.poster-close-btn:hover {
  background: rgba(255, 255, 255, 0.15);
  color: #ffffff;
}

.poster-canvas-wrap {
  border-radius: 16px;
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, 0.12);
  background: #070412;
  margin-bottom: 12px;
}

.poster-canvas {
  display: block;
  width: 100%;
  height: auto;
}

.poster-share-hint {
  margin: 0 0 16px;
  font-size: 12.5px;
  color: rgba(203, 213, 225, 0.78);
  line-height: 1.5;
}

.poster-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  justify-content: flex-end;
}

.btn-poster-download {
  padding: 11px 18px;
  border-radius: 12px;
  border: none;
  background: linear-gradient(135deg, #10b981, #059669);
  color: #ffffff;
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 4px 16px rgba(16, 185, 129, 0.35);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.btn-poster-download:hover {
  transform: translateY(-1px);
  box-shadow: 0 6px 22px rgba(16, 185, 129, 0.5);
}

.btn-poster-linkedin {
  padding: 11px 18px;
  border-radius: 12px;
  border: 1px solid rgba(56, 189, 248, 0.45);
  background: #0a66c2;
  color: #ffffff;
  font-size: 13.5px;
  font-weight: 700;
  cursor: pointer;
  transition: transform 0.2s ease, background 0.2s ease;
}

.btn-poster-linkedin:hover {
  background: #004182;
  transform: translateY(-1px);
}

.btn-poster-copy {
  padding: 11px 16px;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  background: rgba(255, 255, 255, 0.08);
  color: #f1f5f9;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s ease;
}

.btn-poster-copy:hover {
  background: rgba(255, 255, 255, 0.14);
}
</style>
